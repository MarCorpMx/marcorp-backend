<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Me\MeProfileResource;
use App\Http\Requests\Me\UpdateProfileRequest;
use Illuminate\Http\Request;

class MeProfileController extends Controller
{
    /**
     * GET /api/me/profile
     */
    public function index(Request $request): MeProfileResource
    {
        return new MeProfileResource(
            $request->user()
        );
    }

    public function update(UpdateProfileRequest $request): MeProfileResource
    {
        $user = $request->user();

        $data = $request->validated();

        $user->fill([

            'first_name' => $data['first_name'],

            'last_name' => $data['last_name'] ?? null,

            'username' => $data['username'],

            'phone' => $data['phone'],

            'job_title' => $data['job_title'] ?? null,

        ]);

        if (!$user->isDirty()) {

            return new MeProfileResource($user);
        }

        $user->update([

            'first_name' => $data['first_name'],

            'last_name' => $data['last_name'] ?? null,

            'username' => $data['username'],

            'phone' => $data['phone'],

            'job_title' => $data['job_title'] ?? null,

        ]);

        return new MeProfileResource(
            $user->fresh()
        );
    }
}
