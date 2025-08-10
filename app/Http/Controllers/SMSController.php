<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\OptModel;

class SMSController extends Controller
{
    public static $base_url = "https://api.ghasedak.me/v2/verification/send/simple";

    public function sendMessage($phone_number, $code)
    {
        $baseUrl = 'https://api.ghasedak.me/v2/verification/send/simple';
        $apiKey = '50d9f9b32b623f8381d550e74edc2553ff4731813ba2a83af4a53a9928f119f4';
        
        $response = Http::withHeaders([
            'apikey' => $apiKey,
            'cache-control' => 'no-cache',
            'content-type' => 'application/x-www-form-urlencoded',
        ])
        ->asForm()
        ->post(self::$base_url, [
            'receptor' => $phone_number,
            'template' => "asawebinar",
            'type' => "1",
            "param1" => $code
        ]);

        return $response;
    }
    public function sendOPTMessage(Request $request)
    {
        try {
            $random = rand(10000, 99999);
            OptModel::create([
                "phone_no" => $request->receptor,
                "code" => $random,
                "date" => "9999",
                "time" => "9999"
            ]);
            $sent = $this->sendMessage(
                phone_number : $request->receptor,
                code : $random
            );
            return response()->json([
                "msg" => "sent and created",
                "code" => $random,
                "sms_statuscode" => $sent->getStatusCode(),
                "statuscode" => 201
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                "err" => $e->getMessage(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function checkOPT(Request $request)
    {
        try {
            $found = OptModel::where("phone_no", $request->phone_no)
                ->where("code", $request->code);
            if (!$found->first()) {
                return response()->json([
                    "msg" => "not found",
                    "statuscode" => 404
                ], 404);
            }

            $deleted = $found->delete();

            if (!$deleted) {
                return response()->json([
                    "msg" => "could not be deleted",
                    "statuscode" => 400
                ], 400);
            }

            return response()->json([
                "msg" => "deleted",
                "statuscode" => 200
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                "err" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }
}
