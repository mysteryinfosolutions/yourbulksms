# CodeIgniter 4 Usage Guide

You can integrate this library in your CodeIgniter 4 application easily.

## Loading the Client

Since it is PSR-4 compliant, Composer autoloads it automatically. You can initialize it within a controller or service:

```php
<?php

namespace App\Controllers;

use MysteryInfo\YourBulkSms\YourBulkSmsClient;

class Sms extends BaseController
{
    public function sendSms()
    {
        $client = new YourBulkSmsClient([
            'authkey' => 'YOUR_AUTH_KEY',
            'sender'  => 'ABCDEF',
            'route'   => 2,
        ]);

        $response = $client->send('919999999999', 'Hello from CodeIgniter 4!');

        if ($response->success) {
            return "Sent successfully!";
        }
    }
}
```

## Parsing Webhooks

You can retrieve the request data and pass it to the parser:

```php
public function webhook()
{
    $client = new YourBulkSmsClient([
        'authkey' => 'YOUR_AUTH_KEY'
    ]);

    // Pass the raw query or body parameters
    $payload = $this->request->getVar();
    $reports = $client->parseWebhook($payload);

    foreach ($reports->items() as $item) {
        log_message('info', 'DLR: ' . $item->number . ' - ' . $item->status);
    }
}
```
