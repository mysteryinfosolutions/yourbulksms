<?php

namespace MysteryInfo\YourBulkSms\DTO;

class DeliveryReportResponse
{
    public bool $success;
    public ?string $code;
    public ?string $message;
    public mixed $data;
    /**
     * @var string|array|null
     */
    public $raw;

    public function __construct(bool $success, ?string $code, ?string $message, $data = null, $raw = null)
    {
        $this->success = $success;
        $this->code = $code;
        $this->message = $message;
        $this->data = $data;
        $this->raw = $raw;
    }
}
