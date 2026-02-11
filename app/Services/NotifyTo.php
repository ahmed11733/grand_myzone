<?php

namespace App\Services;

use Pusher\PushNotifications\PushNotifications;

class NotifyTo
{
    public static function send($userType, $id, $data)
    {
        $beamsClient = new PushNotifications(array(

            "instanceId" => config('services.Beams.BEAMS_INSTANCE_ID'),
            "secretKey" => config('services.Beams.BEAMS_SECRET_KEY')
        ));
        $userID = $userType . '-' . $id;
        $publishResponse = $beamsClient->publishToUsers(
            array($userID),
            array(
                "fcm" => array(
                    "data" => $data,

                ),
                "apns" => array("aps" => array(
                    "alert" => $data,
                    "sound" => $data['sound'],
                    "badge" => 0,

                    "type" => $data['notify_type'],
                    "target_id" => $data['target_id'],

                )),
                "web" => array(
                    "time_to_live" => 3600,
                    "notification" => $data + [
                        ])
            ));

        return $publishResponse;
    }
}
