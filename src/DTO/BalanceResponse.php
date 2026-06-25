<?php

namespace MysteryInfo\YourBulkSms\DTO;

class BalanceResponse
{
    public bool $success;
    public ?string $code;
    public ?string $message;
    public mixed $balance;
    public mixed $data;
    /**
     * @var string|array|null
     */
    public $raw;

    public function __construct(bool $success, ?string $code, ?string $message, $balance = null, $data = null, $raw = null)
    {
        $this->success = $success;
        $this->code = $code;
        $this->message = $message;
        $this->balance = $balance;
        $this->data = $data;
        $this->raw = $raw;
    }
}
