<?php

namespace MysteryInfo\YourBulkSms;

use MysteryInfo\YourBulkSms\Config\Config;
use MysteryInfo\YourBulkSms\Contracts\SmsGatewayInterface;
use MysteryInfo\YourBulkSms\DTO\BalanceResponse;
use MysteryInfo\YourBulkSms\DTO\DeliveryReportResponse;
use MysteryInfo\YourBulkSms\DTO\SendSmsRequest;
use MysteryInfo\YourBulkSms\DTO\SendSmsResponse;
use MysteryInfo\YourBulkSms\DTO\WebhookReportCollection;
use MysteryInfo\YourBulkSms\Http\GuzzleHttpClient;
use MysteryInfo\YourBulkSms\Parsers\ResponseParser;
use MysteryInfo\YourBulkSms\Parsers\WebhookParser;
use MysteryInfo\YourBulkSms\Support\Helpers;

class YourBulkSmsClient implements SmsGatewayInterface
{
    protected Config $config;
    protected GuzzleHttpClient $httpClient;

    /**
     * @param array|Config $config
     * @param GuzzleHttpClient|null $httpClient
     */
    public function __construct($config, ?GuzzleHttpClient $httpClient = null)
    {
        if (is_array($config)) {
            $this->config = new Config($config);
        } elseif ($config instanceof Config) {
            $this->config = $config;
        } else {
            throw new \InvalidArgumentException("Configuration must be an array or an instance of MysteryInfo\YourBulkSms\Config\Config");
        }

        $this->httpClient = $httpClient ?: new GuzzleHttpClient(
            [],
            (float) $this->config->get('timeout', 30.0)
        );
    }

    /**
     * Get the config instance.
     */
    public function getConfig(): Config
    {
        return $this->config;
    }

    /**
     * Prepare query parameters for SMS requests.
     */
    protected function prepareParams(SendSmsRequest $request): array
    {
        $params = $request->toArray();
        $params['authkey'] = $this->config->get('authkey');

        // Apply defaults if not present in request DTO
        if (!isset($params['sender']) && $this->config->get('sender')) {
            $params['sender'] = $this->config->get('sender');
        }
        if (!isset($params['route']) && $this->config->get('route')) {
            $params['route'] = (int) $this->config->get('route');
        }
        if (!isset($params['country']) && $this->config->get('country') !== null) {
            $params['country'] = $this->config->get('country');
        }
        if (!isset($params['DLT_TE_ID']) && $this->config->get('dlt_te_id')) {
            $params['DLT_TE_ID'] = $this->config->get('dlt_te_id');
        }
        if (!isset($params['response'])) {
            $params['response'] = $this->config->get('default_response_format', 'json');
        }

        return $params;
    }

    /**
     * Send standard SMS.
     */
    public function send($mobiles, string $message, array $options = []): SendSmsResponse
    {
        $normalizedMobiles = Helpers::normalizeMobiles($mobiles);
        $requestDto = new SendSmsRequest($normalizedMobiles, $message, $options);
        $queryParams = $this->prepareParams($requestDto);

        $url = rtrim($this->config->get('base_url'), '/') . '/' . ltrim($this->config->get('send_endpoint'), '/');
        $apiResponse = $this->httpClient->get($url, $queryParams);

        $parsed = ResponseParser::parse($apiResponse->body);

        return new SendSmsResponse(
            $parsed['success'],
            $parsed['code'],
            $parsed['message'],
            $parsed['data'],
            $apiResponse->body
        );
    }

    /**
     * Send Unicode SMS.
     */
    public function sendUnicode($mobiles, string $message, array $options = []): SendSmsResponse
    {
        $options['unicode'] = 1;
        return $this->send($mobiles, $message, $options);
    }

    /**
     * Send scheduled SMS.
     */
    public function sendScheduled($mobiles, string $message, $scheduleAt, array $options = []): SendSmsResponse
    {
        $options['schtime'] = Helpers::normalizeScheduleTime($scheduleAt);
        return $this->send($mobiles, $message, $options);
    }

    /**
     * Send scheduled Unicode SMS.
     */
    public function sendScheduledUnicode($mobiles, string $message, $scheduleAt, array $options = []): SendSmsResponse
    {
        $options['unicode'] = 1;
        $options['schtime'] = Helpers::normalizeScheduleTime($scheduleAt);
        return $this->send($mobiles, $message, $options);
    }

    /**
     * Send International SMS.
     */
    public function sendInternational(string $number, string $message, array $options = []): SendSmsResponse
    {
        $queryParams = [
            'authkey' => $this->config->get('authkey'),
            'number' => trim($number),
            'message' => $message,
        ];

        // Apply route, senderid, and templateid defaults or overrides
        $senderId = $options['senderid'] ?? $this->config->get('sender');
        if ($senderId) {
            $queryParams['senderid'] = $senderId;
        }

        $route = isset($options['route']) ? (int) $options['route'] : $this->config->get('route');
        if ($route !== null) {
            $queryParams['route'] = $route;
        }

        $templateId = $options['templateid'] ?? $this->config->get('dlt_te_id');
        if ($templateId) {
            $queryParams['templateid'] = $templateId;
        }

        if (isset($options['extra_params']) && is_array($options['extra_params'])) {
            $queryParams = array_merge($queryParams, $options['extra_params']);
        }

        $url = rtrim($this->config->get('base_url'), '/') . '/' . ltrim($this->config->get('international_endpoint'), '/');
        $apiResponse = $this->httpClient->get($url, $queryParams);

        $parsed = ResponseParser::parse($apiResponse->body);

        return new SendSmsResponse(
            $parsed['success'],
            $parsed['code'],
            $parsed['message'],
            $parsed['data'],
            $apiResponse->body
        );
    }

    /**
     * Check account route balance.
     */
    public function getBalance($type = 1): BalanceResponse
    {
        $queryParams = [
            'authkey' => $this->config->get('authkey'),
            'type' => (int) $type,
        ];

        $url = rtrim($this->config->get('base_url'), '/') . '/' . ltrim($this->config->get('balance_endpoint'), '/');
        $apiResponse = $this->httpClient->get($url, $queryParams);

        $parsed = ResponseParser::parse($apiResponse->body);

        // Extract balance if structure supports it
        $balance = null;
        if (is_array($parsed['data'])) {
            $balance = $parsed['data']['balance'] ?? null;
        } elseif (is_numeric($parsed['data'])) {
            $balance = $parsed['data'];
        }

        return new BalanceResponse(
            $parsed['success'],
            $parsed['code'],
            $parsed['message'],
            $balance,
            $parsed['data'],
            $apiResponse->body
        );
    }

    /**
     * Get delivery report for a specific message ID.
     */
    public function getDeliveryReport(string $messageId): DeliveryReportResponse
    {
        $queryParams = [
            'authkey' => $this->config->get('authkey'),
            'msg_id' => trim($messageId),
        ];

        $url = rtrim($this->config->get('base_url'), '/') . '/' . ltrim($this->config->get('delivery_report_endpoint'), '/');
        $apiResponse = $this->httpClient->get($url, $queryParams);

        $parsed = ResponseParser::parse($apiResponse->body);

        return new DeliveryReportResponse(
            $parsed['success'],
            $parsed['code'],
            $parsed['message'],
            $parsed['data'],
            $apiResponse->body
        );
    }

    /**
     * Parse webhook payload into WebhookReportCollection.
     */
    public function parseWebhook(array $payload): WebhookReportCollection
    {
        return WebhookParser::parse($payload);
    }
}
