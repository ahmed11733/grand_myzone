<?php

namespace App\Http\Controllers\Api\V100\Advertisements;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Services\RespondActive;

class DeleteAdvertisement extends Controller
{
    public function __invoke(Advertisement $advertisement)
    {
        $advertisement->delete();
        if(count($advertisement->notifications)>0) {
            $advertisement->notifications()->delete();
        }

        return RespondActive::success('The action ran successfully!');
    }
}
