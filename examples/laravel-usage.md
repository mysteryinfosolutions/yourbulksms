# Laravel Usage Guide

## Configuration

First, publish the config file using:
```bash
php artisan vendor:publish --tag="yourbulksms-config"
```

This will create `config/yourbulksms.php` in your Laravel project. You can customize the settings in it or set the environment variables in your `.env` file:
```env
YOURBULKSMS_AUTHKEY=your_auth_key
YOURBULKSMS_SENDER=ABCDEF
YOURBULKSMS_ROUTE=2
```

## Basic Usage

Using Dependency Injection:
```php
use MysteryInfo\YourBulkSms\YourBulkSmsClient;

class SmsController extends Controller
{
    public function sendSms(YourBulkSmsClient $client)
    {
        $response = $client->send('919999999999', 'Hello from Laravel!');
        
        if ($response->success) {
            return "SMS Sent successfully. Message ID: " . $response->code;
        }
    }
}
```

Using Facade:
```php
use MysteryInfo\YourBulkSms\Laravel\Facades\YourBulkSms;

$response = YourBulkSms::send(['919999999999'], 'Hello via Facade!');
```

## Handling Webhooks

In your Webhook controller:
```php
use MysteryInfo\YourBulkSms\YourBulkSmsClient;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function handle(Request $request, YourBulkSmsClient $client)
    {
        // Parse the full request data
        $reports = $client->parseWebhook($request->all());

        foreach ($reports->items() as $item) {
            Log::info("SMS Status Update", [
                'request_id'  => $item->requestId,
                'number'      => $item->number,
                'status_code' => $item->status,
                'description' => $item->description,
                'date'        => $item->date,
            ]);
        }

        return response()->json(['status' => 'success']);
    }
}
```
