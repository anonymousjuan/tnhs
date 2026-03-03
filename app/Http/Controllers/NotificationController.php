<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;

class NotificationController extends Controller
{
    public function sendSMS($number, $message)
    {
        $client = new Client();

        $client->post('https://semaphore.co/api/v4/messages', [
            'form_params' => [
                'apikey' => env('SEMAPHORE_API_KEY'),
                'number' => $number,
                'message' => $message
            ]
        ]);
    }
}