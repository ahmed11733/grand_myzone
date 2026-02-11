<?php

namespace App\Services\External;


use GuzzleHttp\Client;

class SMSMISR
{
    static function sendOTP($data)
    {

//        try {
            $client = new Client();
            $baseUri = "https://smsmisr.com/api/OTP/";
            $getParams = [
                'environment' => config('services.smsmisr.environment'),
                'username'    => config('services.smsmisr.username'),
                'password'    => config('services.smsmisr.password'),
                'sender'      => config('services.smsmisr.sender_id'),
                'template'    => config('services.smsmisr.otp_template'),
                'mobile'      => '+20'.trim($data['phone'],'0'),

                'otp'         => $data['verification_code'],
            ];

            $response = $client->post($baseUri, [
                'query' => $getParams,
            ]);

            $result = json_decode($response->getBody()->getContents());
            //TODO: Needs improvement?
            $code = $result->code ?? $result->Code;
            switch ($code) {
                case 4901 :
                    return true;
                case 4903 :
                    return 'invalid user name or password';
                case 4904 :
                    return 'invalid sender id';
                case 4905 :
                    return 'invalid mobile number';
                case 4906 :
                    return 'Insufficient Credit';
                case 4907 :
                    return 'Server under updating';
                case 4908 :
                    return 'Invalid OTP';
                case 4909 :
                    return 'Invalid Template Token';
                case 4912 :
                    return 'Invalid Environment';
            }

//        } catch (\Exception $e) {
//            $log = \Log::build([
//                'driver' => 'daily',
//                'path'   => storage_path('logs/sms-'.class_basename(__CLASS__).'.log'),
//                'level'  => 'debug',
//                'days'   => 14,
//
//            ]);
//            $log->debug(get_class($e));
//            $log->debug($e->getCode());
//            $log->debug($e->getMessage());
//            return 'Error while sending sms';
//        }
        return true;
    }

    static function sendSMS($data)
    {

        try {
            $client = new Client();
            $baseUri = "https://smsmisr.com/api/SMS/";
            $getParams = [
                'environment' => config('services.smsmisr.environment'),
                'username' => config('services.smsmisr.username'),
                'password' => config('services.smsmisr.password'),
                'language' => config('services.smsmisr.default_language'),
                'sender' => config('services.smsmisr.sender_id'),
                'mobile' => $data['phone'],
                'message' => $data['message'],
                'DelayUntil' => $data['delay_unit'],
            ];

            $response = $client->post($baseUri, [
                'query' => $getParams,
            ]);

            $result = json_decode($response->getBody()->getContents());

            //TODO: ?
            $code = $result->Code ?? null;

            switch ($code) {
                case 1901 :
                    return 'Code sent successfully';
                case 1902 :
                    return 'Invalid Request';
                case 1903 :
                    return 'Invalid value in username or password field';
                case 1904 :
                    return 'Invalid value in "sender" field';
                case 1905 :
                    return 'Invalid value in "mobile" field';
                case 1906 :
                    return 'Insufficient Credit';
                case 1907 :
                    return 'Server under updating';
                case 1908 :
                    return 'Invalid Date & Time format in “DelayUntil=” parameter';
                case 1909 :
                    return 'Invalid Message';
                case 1910 :
                    return 'Invalid Language';
                case 1911 :
                    return 'Text is too long';
                case 1912 :
                    return 'Invalid Environment';
            }


        } catch (\Exception $e) {
            return 'Error while sending sms';

        }

    }



}
