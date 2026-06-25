<?php

require_once __DIR__ . '/../vendor/autoload.php';

use MysteryInfo\YourBulkSms\YourBulkSmsClient;

$client = new YourBulkSmsClient([
    'authkey' => '3232686f6d617338333523',
    'sender'  => 'ABCDEF',
    'route'   => 2,
    'country' => 0,
    'dlt_te_id' => '123456',
]);

// 1. Send SMS
$response = $client->send(
    ['919999999990', '919999999999'],
    'Hello from Mystery Info Solutions'
);

echo "Success: " . ($response->success ? 'Yes' : 'No') . "\n";
echo "Code: " . $response->code . "\n";
echo "Message: " . $response->message . "\n";

// 2. Check Balance
$balanceResponse = $client->getBalance();
echo "Balance Status: " . ($balanceResponse->success ? 'Success' : 'Failed') . "\n";
echo "Current Balance: " . $balanceResponse->balance . "\n";
