<?php

namespace MysteryInfo\YourBulkSms\Contracts;

use MysteryInfo\YourBulkSms\DTO\SendSmsResponse;
use MysteryInfo\YourBulkSms\DTO\BalanceResponse;
use MysteryInfo\YourBulkSms\DTO\DeliveryReportResponse;
use MysteryInfo\YourBulkSms\DTO\WebhookReportCollection;

interface SmsGatewayInterface
{
    /**
     * Send standard SMS.
     */
    public function send($mobiles, string $message, array $options = []): SendSmsResponse;

    /**
     * Send Unicode SMS.
     */
    public function sendUnicode($mobiles, string $message, array $options = []): SendSmsResponse;

    /**
     * Send scheduled SMS.
     */
    public function sendScheduled($mobiles, string $message, $scheduleAt, array $options = []): SendSmsResponse;

    /**
     * Send scheduled Unicode SMS.
     */
    public function sendScheduledUnicode($mobiles, string $message, $scheduleAt, array $options = []): SendSmsResponse;

    /**
     * Send International SMS.
     */
    public function sendInternational(string $number, string $message, array $options = []): SendSmsResponse;

    /**
     * Check account route balance.
     */
    public function getBalance($type = 1): BalanceResponse;

    /**
     * Get delivery report for a specific message ID.
     */
    public function getDeliveryReport(string $messageId): DeliveryReportResponse;

    /**
     * Parse webhook payload into WebhookReportCollection.
     */
    public function parseWebhook(array $payload): WebhookReportCollection;
}
