<?php

namespace App\Http\Controllers\Api\V100\Auth;

use App\Http\Controllers\Controller;
use Pusher\PushNotifications\PushNotifications;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GenerateBeamsToken extends Controller
{
    /**
     * Generate Pusher Beams authentication token for the authenticated user
     */
    public function __invoke(Request $request)
    {
        try {
            $beamsClient = new PushNotifications([
                "instanceId" => config('services.Beams.BEAMS_INSTANCE_ID'),
                "secretKey" => config('services.Beams.BEAMS_SECRET_KEY')
            ]);

            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }

            $beamsToken = $beamsClient->generateToken("users-".auth('sanctum')->user()->id);

            return response()->json($beamsToken);
        } catch (\Exception $e) {
            Log::error('Beams Token Generation Error: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Failed to generate authentication token'
            ], 500);
        }
    }
}
