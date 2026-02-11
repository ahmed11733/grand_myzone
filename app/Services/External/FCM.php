<?php

namespace App\Services\External;

use Google\Auth\Credentials\ServiceAccountCredentials;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class FCM
{
    /**
     * Load Firebase service account credentials
     */
    private static function getCredentials(): ?array
    {
        $path = config('services.fcm.credentials_path');

        if (!$path) {
            Log::error('FCM: credentials_path missing');
            return null;
        }

        $json = filter_var($path, FILTER_VALIDATE_URL)
            ? @file_get_contents($path)
            : (file_exists($path) ? file_get_contents($path) : null);

        if (!$json) {
            Log::error('FCM: unable to read credentials');
            return null;
        }

        return json_decode($json, true);
    }

    /**
     * Get OAuth2 access token
     */
    private static function getAccessToken(): ?string
    {
        $credentialsData = self::getCredentials();
        if (!$credentialsData) {
            return null;
        }

        $credentials = new ServiceAccountCredentials(
            ['https://www.googleapis.com/auth/firebase.messaging'],
            $credentialsData
        );

        $token = $credentials->fetchAuthToken();

        return $token['access_token'] ?? null;
    }

    /**
     * Send FCM notification
     */
    public static function send($tokens, array $data): array
    {
        $tokens = is_array($tokens) ? $tokens : [$tokens];

        $projectId = config('services.fcm.project_id');
        if (!$projectId) {
            Log::error('FCM: project_id missing');
            return [];
        }

        $accessToken = self::getAccessToken();
        if (!$accessToken) {
            Log::error('FCM: failed to obtain access token');
            return [];
        }

        $client = new Client([
            'timeout' => 10,
        ]);

        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

        $results = [];

        foreach ($tokens as $token) {
//            try {
                $payload = [
                    'message' => [
                        'token' => $token,
                        'notification' => [
                            'title' => $data['title'] ?? '',
                            'body'  => $data['body'] ?? '',
                        ],
                        'data' => array_map('strval', $data),
                    ],
                ];

                $response = $client->post($url, [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $accessToken,
                        'Content-Type'  => 'application/json',
                    ],
                    'json' => $payload,
                ]);

//                dd('ss', $response);

                $body = json_decode($response->getBody()->getContents(), true);
                $results[] = $body;

                Log::info('FCM sent', [
                    'name' => $body['name'] ?? null,
                ]);

//            } catch (\GuzzleHttp\Exception\ClientException $e) {
//                $error = $e->getResponse()
//                    ? $e->getResponse()->getBody()->getContents()
//                    : $e->getMessage();
//
//                Log::error('FCM error', ['error' => $error]);
//                $results[] = $error;
//            }
        }

        return $results;
    }
}
