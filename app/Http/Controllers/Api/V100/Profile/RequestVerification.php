<?php

namespace App\Http\Controllers\Api\V100\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Profile\RequestVerificationRequest;
use App\Http\Resources\UserResource;
use App\Services\RespondActive;

class RequestVerification extends Controller
{
    public function __invoke(RequestVerificationRequest $request)
    {
        $user = $request->user();

        $user->update([
            'requested_verified_from' => $request->verified_from,
            'requested_verified_to' => $request->verified_to,
            'verification_request_status' => 'pending',
            'verification_request_notes' => $request->notes,
        ]);

        return RespondActive::success(
            __('Verification request submitted successfully.'),
            new UserResource($user->fresh())
        );
    }
}
