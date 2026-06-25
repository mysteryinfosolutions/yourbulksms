<?php

namespace MysteryInfo\YourBulkSms\Tests;

use PHPUnit\Framework\TestCase;
use MysteryInfo\YourBulkSms\YourBulkSmsClient;
use MysteryInfo\YourBulkSms\Http\GuzzleHttpClient;
use MysteryInfo\YourBulkSms\DTO\ApiResponse;
use MysteryInfo\YourBulkSms\Support\ResponseCode;
use MysteryInfo\YourBulkSms\Support\Helpers;
use MysteryInfo\YourBulkSms\Parsers\WebhookParser;

class YourBulkSmsClientTest extends TestCase
{
    private array $defaultConfig = [
        'authkey' => 'test_authkey_123',
        'sender' => 'MYTEST',
        'route' => 2,
    ];

    /**
     * Test Mobile list normalization.
     */
    public function testMobileNormalization(): void
    {
        $this->assertEquals('919999999990,919999999999', Helpers::normalizeMobiles(['919999999990', ' 919999999999 ']));
        $this->assertEquals('919999999999', Helpers::normalizeMobiles('919999999999'));
    }

    /**
     * Test Date normalization.
     */
    public function testDateNormalization(): void
    {
        $dateTime = new \DateTime('2023-01-14 16:38:41');
        $this->assertEquals('2023-01-14 16:38:41', Helpers::normalizeScheduleTime($dateTime));
        $this->assertEquals('2023-01-14 16:38:41', Helpers::normalizeScheduleTime('2023-01-14 16:38:41'));
    }

    /**
     * Test ResponseCode support mappings.
     */
    public function testResponseCodeMapping(): void
    {
        $this->assertTrue(ResponseCode::isSuccess('001'));
        $this->assertFalse(ResponseCode::isSuccess('002'));
        $this->assertEquals('Campaigning is successful', ResponseCode::message('001'));
        $this->assertEquals('Invalid username & password', ResponseCode::message('002'));
    }

    /**
     * Test standard send SMS parameters generation and HTTP execution.
     */
    public function testSendSmsParamsGeneration(): void
    {
        $mockHttp = $this->createMock(GuzzleHttpClient::class);
        $mockHttp->expects($this->once())
            ->method('get')
            ->with(
                $this->equalTo('http://login.yourbulksms.com/api/sendhttp.php'),
                $this->callback(function ($params) {
                    return $params['authkey'] === 'test_authkey_123' &&
                           $params['mobiles'] === '919999999990,919999999999' &&
                           $params['message'] === 'Hello Test' &&
                           $params['sender'] === 'MYTEST' &&
                           $params['route'] === 2 &&
                           $params['response'] === 'json';
                })
            )
            ->willReturn(new ApiResponse(200, '{"status":"001"}'));

        $client = new YourBulkSmsClient($this->defaultConfig, $mockHttp);
        $response = $client->send(['919999999990', '919999999999'], 'Hello Test');

        $this->assertTrue($response->success);
        $this->assertEquals('001', $response->code);
    }

    /**
     * Test Unicode parameter generation.
     */
    public function testUnicodeRequest(): void
    {
        $mockHttp = $this->createMock(GuzzleHttpClient::class);
        $mockHttp->expects($this->once())
            ->method('get')
            ->with(
                $this->anything(),
                $this->callback(function ($params) {
                    return isset($params['unicode']) && $params['unicode'] === 1;
                })
            )
            ->willReturn(new ApiResponse(200, '001'));

        $client = new YourBulkSmsClient($this->defaultConfig, $mockHttp);
        $response = $client->sendUnicode('919999999999', 'Unicode Msg');

        $this->assertTrue($response->success);
    }

    /**
     * Test Scheduled time parameter generation.
     */
    public function testScheduledRequest(): void
    {
        $mockHttp = $this->createMock(GuzzleHttpClient::class);
        $mockHttp->expects($this->once())
            ->method('get')
            ->with(
                $this->anything(),
                $this->callback(function ($params) {
                    return isset($params['schtime']) && $params['schtime'] === '2026-07-01 12:00:00';
                })
            )
            ->willReturn(new ApiResponse(200, '001'));

        $client = new YourBulkSmsClient($this->defaultConfig, $mockHttp);
        $response = $client->sendScheduled('919999999999', 'Sched Msg', '2026-07-01 12:00:00');

        $this->assertTrue($response->success);
    }

    /**
     * Test international request params.
     */
    public function testInternationalRequest(): void
    {
        $mockHttp = $this->createMock(GuzzleHttpClient::class);
        $mockHttp->expects($this->once())
            ->method('get')
            ->with(
                $this->equalTo('http://login.yourbulksms.com/api/global-smsapi.php'),
                $this->callback(function ($params) {
                    return $params['authkey'] === 'test_authkey_123' &&
                           $params['number'] === '1234567890' &&
                           $params['message'] === 'Int Msg' &&
                           $params['senderid'] === 'MYTEST' &&
                           $params['route'] === 2;
                })
            )
            ->willReturn(new ApiResponse(200, '001'));

        $client = new YourBulkSmsClient($this->defaultConfig, $mockHttp);
        $response = $client->sendInternational('1234567890', 'Int Msg');

        $this->assertTrue($response->success);
    }

    /**
     * Test Webhook Query String parsing.
     */
    public function testWebhookQueryStringParser(): void
    {
        $payload = [
            'requestId' => '12345',
            'userId' => '67890',
            'status' => '000',
            'date' => '1680766504000',
            'senderId' => 'TXTSMS',
            'number' => '919999999999',
            'desc' => 'Delivered'
        ];

        $collection = WebhookParser::parse($payload);
        $items = $collection->items();

        $this->assertCount(1, $items);
        $this->assertEquals('12345', $items[0]->requestId);
        $this->assertEquals('919999999999', $items[0]->number);
        $this->assertEquals('000', $items[0]->status);
        $this->assertEquals('Delivered', $items[0]->description);
    }

    /**
     * Test Webhook JSON POST data parsing.
     */
    public function testWebhookJsonPostParser(): void
    {
        $jsonData = '[
            {
                "requestId": "35666",
                "userId": "38229",
                "report": [
                    {
                        "desc": "Delivered",
                        "status": "000",
                        "number": "91XXXXXXXXXX",
                        "date": "2015-06-10 17:09:32.0"
                    }
                ],
                "senderId": "TXTSMS"
            }
        ]';

        $payload = ['data' => $jsonData];
        $collection = WebhookParser::parse($payload);
        $items = $collection->items();

        $this->assertCount(1, $items);
        $this->assertEquals('35666', $items[0]->requestId);
        $this->assertEquals('91XXXXXXXXXX', $items[0]->number);
        $this->assertEquals('000', $items[0]->status);
        $this->assertEquals('Delivered', $items[0]->description);
    }
}
