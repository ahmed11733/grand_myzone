<?php

namespace App\Http\Controllers\Api\V100\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Settings\SetCallUsRequest;
use App\Models\ContactUs;
use App\Services\RespondActive;
use Mail;

class SetContactUs extends Controller
{
    public function __invoke(SetCallUsRequest $request)
    {
        $contact_us = ContactUs::create([
            'user_id'   => auth('sanctum')->user() ? auth('sanctum')->user()->id : Null,
            'name'      => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'message'   => $request->message,
        ]);

        $data = [
            'name'      => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'content'   => $request->message,
        ];

        Mail::send('mail', $data, function($message) {
            $message->to('support@myzzone.com')
                ->from('xyz@gmail.com', 'Myzzone')
                ->subject('Myzzone contact us');
        });

        return RespondActive::success('The action ran successfully!', $contact_us);
    }
}
