<?php

require_once __DIR__ . '/../vendor/autoload.php';

use MysteryInfo\YourBulkSms\YourBulkSmsClient;

// Client doesn't strictly need configuration just to parse webhooks,
// but authkey is required in constructor validation.
$client = new YourBulkSmsClient([
    'authkey' => '3232686f6d617338333523',
]);

// Variant A (Query String parameters passed to page)
// e.g. http://yourdomain.com/webhook.php?requestId=35666&userId=38229&status=000&date=1680766504000&senderId=TXTSMS&number=919999999999&desc=Delivered
$reportsFromQuery = $client->parseWebhook($_GET);

foreach ($reportsFromQuery->items() as $item) {
    echo "Request ID: " . $item->requestId . "\n";
    echo "Recipient Number: " . $item->number . "\n";
    echo "Status Code: " . $item->status . "\n";
    echo "Status Description: " . $item->description . "\n";
    echo "Delivered At: " . $item->date . "\n\n";
}

// Variant B (POST payload where $_REQUEST['data'] contains a JSON array of reports)
// e.g. from $_REQUEST or $_POST
$reportsFromPost = $client->parseWebhook($_REQUEST);

foreach ($reportsFromPost->items() as $item) {
    echo "POST Request ID: " . $item->requestId . "\n";
    echo "POST Recipient Number: " . $item->number . "\n";
    echo "POST Status: " . $item->status . "\n";
    echo "POST Description: " . $item->description . "\n";
    echo "POST Delivered At: " . $item->date . "\n\n";
}
