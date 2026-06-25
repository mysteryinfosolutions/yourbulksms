<?php

namespace MysteryInfo\YourBulkSms\Http;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use MysteryInfo\YourBulkSms\DTO\ApiResponse;
use MysteryInfo\YourBulkSms\Exceptions\ApiException;

class GuzzleHttpClient
{
    private GuzzleClient $client;
    private float $timeout;

    public function __construct(array $guzzleOptions = [], float $timeout = 30.0)
    {
        $this->timeout = $timeout;
        $this->client = new GuzzleClient(array_merge([
            'timeout' => $this->timeout,
        ], $guzzleOptions));
    }

    /**
     * Send GET request.
     *
     * @throws ApiException
     */
    public function get(string $url, array $queryParams = []): ApiResponse
    {
        try {
            $response = $this->client->get($url, [
                'query' => $queryParams,
            ]);

            return new ApiResponse(
                $response->getStatusCode(),
                (string) $response->getBody(),
                $response->getHeaders()
            );
        } catch (GuzzleException $e) {
            throw new ApiException("HTTP GET Request to '{$url}' failed: " . $e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * Send POST request.
     *
     * @throws ApiException
     */
    public function post(string $url, array $params = [], array $headers = []): ApiResponse
    {
        try {
            $response = $this->client->post($url, [
                'form_params' => $params,
                'headers' => $headers,
            ]);

            return new ApiResponse(
                $response->getStatusCode(),
                (string) $response->getBody(),
                $response->getHeaders()
            );
        } catch (GuzzleException $e) {
            throw new ApiException("HTTP POST Request to '{$url}' failed: " . $e->getMessage(), $e->getCode(), $e);
        }
    }
}
