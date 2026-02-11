<?php

namespace App\Services;
use Pusher\PushNotifications\PushNotifications;

class NotifyFor
{
    public static function send($interest,$data){
        $beamsClient = new PushNotifications(array(

            "instanceId" => config('services.Beams.BEAMS_INSTANCE_ID'),
            "secretKey" => config('services.Beams.BEAMS_SECRET_KEY')
        ));

        if($interest!='all') {
            $publishResponse = $beamsClient->publishToInterests(
                array($interest),
                array(
                    "fcm" => array(
                        "data" => $data,

                    ),
                    "apns" => array("aps" => array(
                        "alert" =>
                            $data,
                        "sound" => $data['sound'],
                        "badge" => 0,
                        "type" => $data['type'],
                    )),
                ));
        }else{
            $publishResponse = $beamsClient->publishToInterests(
                array('users'),
                array(
                    "fcm" => array(
                        "data" => $data,

                    ),
                    "apns" => array("aps" => array(
                        "alert" => array(
                            $data

                        ),
                        "sound" => "default",
                        "badge" => 0,

                        "type" => $data['type'],


                    )),
                ));
            $publishResponse = $beamsClient->publishToInterests(
                array('providers'),
                array(
                    "fcm" => array(
                        "data" => $data,

                    ),
                    "apns" => array("aps" => array(
                        "alert" => array(
                            $data

                        ),
                        "sound" => "default",
                        "badge" => 0,

                        "type" => $data['type'],


                    )),
                ));
        }

        return $publishResponse;
    }
}
