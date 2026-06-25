<?php

namespace MysteryInfo\YourBulkSms\DTO;

class WebhookReportItem
{
    public ?string $requestId;
    public ?string $userId;
    public ?string $senderId;
    public ?string $number;
    public ?string $status;
    public ?string $description;
    public ?string $date;
    public mixed $raw;

    public function __construct(array $data)
    {
        $this->requestId = $data['requestId'] ?? null;
        $this->userId = $data['userId'] ?? null;
        $this->senderId = $data['senderId'] ?? null;
        $this->number = $data['number'] ?? null;
        $this->status = $data['status'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->date = $data['date'] ?? null;
        $this->raw = $data['raw'] ?? $data;
    }
}
