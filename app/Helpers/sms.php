<?php
use Twilio\Rest\Client;

function sendSms($to, $message)
{
    $sid = env('TWILIO_SID');
    $token = env('TWILIO_AUTH_TOKEN');
    $from = env('TWILIO_PHONE');

    $client = new Client($sid, $token);

    $client->messages->create($to, [
        'from' => $from,
        'body' => $message
    ]);
}