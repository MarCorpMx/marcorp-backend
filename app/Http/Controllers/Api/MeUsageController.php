<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UsageService;
use Illuminate\Http\Request;

class MeUsageController extends Controller
{
    public function __construct(
        protected UsageService $usageService
    ) {}

    public function index(Request $request)
    {
        $organization = $request->attributes->get('organization');
        $subsystem = $request->attributes->get('subsystem');
        $user = $request->user();

        return response()->json([
            'data' => $this->usageService->summary(
                $organization,
                $user->id,
                $subsystem->key
            )
        ]);
    }
}
