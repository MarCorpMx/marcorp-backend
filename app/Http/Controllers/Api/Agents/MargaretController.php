<?php

namespace App\Http\Controllers\Api\Agents;

use App\Agents\Margaret\ReplyGuard;
use App\Agents\Margaret\Rules;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agents\StoreMargaretRequest;
use App\Services\Agents\Margaret\ProviderFactory;
use Illuminate\Http\JsonResponse;
use Throwable;

class MargaretController extends Controller
{
    public function __construct(
        protected Rules $rules,
        protected ProviderFactory $providers,
        protected ReplyGuard $guard,
    ) {}

    public function store(StoreMargaretRequest $request): JsonResponse
    {
        $data = $request->validated();
        $lang = $data['lang'];
        $case = $this->rules->classify($data['message']);

        $input = $this->guard->checkInput($data['message'], $lang);

        if ($input['blocked'] && $input['enforce']) {
            return $this->respond($this->guard->fallback($lang, $case, $data['message']), $case);
        }

        $draft = null;

        try {
            $draft = $this->providers->make()->ask(
                $data['message'],
                $lang,
                $case['service'],
                $data['sessionId'],
            );
        } catch (Throwable $e) {
            logger()->error('MARGARET_PROVIDER_FAILED', [
                'driver' => config('services.margaret.driver'),
            ]);
        }

        $result = $this->guard->checkOutput($draft, $lang, $case, $data['message']);

        logger()->info('MARGARET_INTENT', [
            'lang' => $lang,
            'bucket' => $this->rules->bucket($case),
            'service' => $case['service'],
            'action' => $case['action'],
            'reason' => $result['reason'] ?? null,
        ]);

        return $this->respond($result, $case);
    }

    /**
     * @param array{reply:string,link:?array{label:string,url:string,external:bool}} $result
     * @param array{service:string|null,action:string,topic:string} $case
     */
    private function respond(array $result, array $case): JsonResponse
    {
        return response()->json([
            'reply' => $result['reply'],
            'service' => $case['service'],
            'action' => $case['action'],
            'link' => $result['link'] ?? null,
        ]);
    }
}
