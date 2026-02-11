<?php

namespace App\Http\Controllers\Api\V100\Profile;

use App\Http\Controllers\Controller;
use App\Http\Resources\Advertisements\AdvertisementsResource;
use App\Http\Resources\Message\MessageResource;
use App\Models\Advertisement;
use App\Models\Message;
use App\Services\RespondActive;
use Illuminate\Http\Request;

class GetProfileAdvertisement extends Controller
{
    public function __invoke(Request $request, Message $message)
    {
        $advertisements =
        Advertisement::where('user_id', $request->user()->id)
        ->where('title', 'like', '%'.$request->search.'%')
        ->with('value', 'images','properties')
            ->orderBy('created_at','desc')
        ->paginate();

        $data['advertisements'] = AdvertisementsResource::collection($advertisements)->response()->getData();

        return RespondActive::success('The action ran successfully!', $data);
    }
}
