<?php

namespace App\Http\Controllers\Api\V100\Advertisements;

use App\Http\Controllers\Controller;
use App\Http\Resources\Advertisements\AdvertisementDetailsResource;
use App\Models\Advertisement;
use App\Models\User;
use App\Services\RespondActive;

class GetAdvertisementDetails extends Controller
{
    public function __invoke($id)
    {
        $advertisement = Advertisement::with('government', 'city', 'properties', 'user', 'comments')
        ->findOrFail($id);

        $advertisement = new AdvertisementDetailsResource($advertisement);

        /**
         * @var User $viewer
         */
        $viewer = auth('sanctum')->user() ?? null;
        $owner = $advertisement->user;

        // Increase views only if viewer is not the owner
        if ($viewer && $viewer->id !== $owner->id) {
            $advertisement->increment('view_count');

            if ($owner->isCurrentlyVerified() && $owner->verified_views_remaining > 0) {
                $owner->decrement('verified_views_remaining');
            }
        }

        return RespondActive::success('The action ran successfully!', $advertisement);
    }
}
