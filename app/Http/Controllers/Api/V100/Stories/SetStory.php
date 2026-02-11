<?php

namespace App\Http\Controllers\Api\V100\Stories;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Stories\SetStoriesRequest;
use App\Services\RespondActive;

class SetStory extends Controller
{
    public function __invoke(SetStoriesRequest $request)
    {
        if ($request->user()->advertisements()->count() < 0) {
            return RespondActive::clientError('You must have an ad to be able to place a status.');
        }

        foreach ($request->file('files') as $file) {
            if(preg_match('(mp4|mov|wmv|flv|avi|ogg|qt)', $file->getClientOriginalName()) === 1) {
                $type = 'video';
            }else {
                $type = 'image';
            }

            $request->user()->stories()->create([
                'file_type'     => $type,
                'file'          => $file,
                'filter_image'  => $request->filter_image,
            ]);
        }

        return RespondActive::success('The action ran successfully!');
    }
}
