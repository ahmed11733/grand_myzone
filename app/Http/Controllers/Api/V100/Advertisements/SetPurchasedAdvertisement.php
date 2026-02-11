<?php

namespace App\Http\Controllers\Api\V100\Advertisements;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Services\RespondActive;

class SetPurchasedAdvertisement extends Controller
{
    public function __invoke(Advertisement $advertisement)
    {
        $advertisement->update([
            'purchased' => 1
        ]);

        return RespondActive::success('The action ran successfully!');
    }
}
