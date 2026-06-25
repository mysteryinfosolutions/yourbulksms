<?php

namespace MysteryInfo\YourBulkSms\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \MysteryInfo\YourBulkSms\DTO\SendSmsResponse send(array|string $mobiles, string $message, array $options = [])
 * @method static \MysteryInfo\YourBulkSms\DTO\SendSmsResponse sendUnicode(array|string $mobiles, string $message, array $options = [])
 * @method static \MysteryInfo\YourBulkSms\DTO\SendSmsResponse sendScheduled(array|string $mobiles, string $message, \DateTimeInterface|string $scheduleAt, array $options = [])
 * @method static \MysteryInfo\YourBulkSms\DTO\SendSmsResponse sendScheduledUnicode(array|string $mobiles, string $message, \DateTimeInterface|string $scheduleAt, array $options = [])
 * @method static \MysteryInfo\YourBulkSms\DTO\SendSmsResponse sendInternational(string $number, string $message, array $options = [])
 * @method static \MysteryInfo\YourBulkSms\DTO\BalanceResponse getBalance(int|string $type = 1)
 * @method static \MysteryInfo\YourBulkSms\DTO\DeliveryReportResponse getDeliveryReport(string $messageId)
 * @method static \MysteryInfo\YourBulkSms\DTO\WebhookReportCollection parseWebhook(array $payload)
 *
 * @see \MysteryInfo\YourBulkSms\YourBulkSmsClient
 */
class YourBulkSms extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'yourbulksms';
    }
}
