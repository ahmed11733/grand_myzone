<?php

namespace App\Http\Controllers\Api\V100\Advertisements;

use App\Http\Controllers\Controller;
use App\Models\AdvertisementImage;
use App\Services\RespondActive;

class DeleteAdvertisementImage extends Controller
{
    public function __invoke( $advertisementImage)
    {
        AdvertisementImage::whereId($advertisementImage)->first()->delete();

        return RespondActive::success('The action ran successfully!');
    }
}
