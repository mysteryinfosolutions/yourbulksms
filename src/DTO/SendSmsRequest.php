<?php

namespace MysteryInfo\YourBulkSms\DTO;

class SendSmsRequest
{
    public string $mobiles;
    public string $message;
    public ?string $sender = null;
    public ?int $route = null;
    public ?string $country = null;
    public ?string $dltTeId = null;
    public ?string $response = null;
    public ?int $unicode = null;
    public ?string $schtime = null;
    public array $extraParams = [];

    public function __construct(string $mobiles, string $message, array $options = [])
    {
        $this->mobiles = $mobiles;
        $this->message = $message;

        $this->sender = $options['sender'] ?? null;
        $this->route = isset($options['route']) ? (int) $options['route'] : null;
        $this->country = $options['country'] ?? null;
        $this->dltTeId = $options['dlt_te_id'] ?? null;
        $this->response = $options['response'] ?? null;
        $this->unicode = isset($options['unicode']) ? (int) $options['unicode'] : null;
        $this->schtime = $options['schtime'] ?? null;

        // Any additional raw options not explicitly mapped
        if (isset($options['extra_params']) && is_array($options['extra_params'])) {
            $this->extraParams = $options['extra_params'];
        }
    }

    /**
     * Convert the request DTO to query parameters array.
     */
    public function toArray(): array
    {
        $params = [
            'mobiles' => $this->mobiles,
            'message' => $this->message,
        ];

        if ($this->sender !== null) {
            $params['sender'] = $this->sender;
        }
        if ($this->route !== null) {
            $params['route'] = $this->route;
        }
        if ($this->country !== null) {
            $params['country'] = $this->country;
        }
        if ($this->dltTeId !== null) {
            $params['DLT_TE_ID'] = $this->dltTeId;
        }
        if ($this->response !== null) {
            $params['response'] = $this->response;
        }
        if ($this->unicode !== null) {
            $params['unicode'] = $this->unicode;
        }
        if ($this->schtime !== null) {
            $params['schtime'] = $this->schtime;
        }

        return array_merge($params, $this->extraParams);
    }
}
