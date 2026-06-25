<?php

namespace MysteryInfo\YourBulkSms\DTO;

class WebhookReportCollection
{
    /**
     * @var WebhookReportItem[]
     */
    private array $items;

    /**
     * @param WebhookReportItem[] $items
     */
    public function __construct(array $items = [])
    {
        $this->items = $items;
    }

    /**
     * Get items in the collection.
     *
     * @return WebhookReportItem[]
     */
    public function items(): array
    {
        return $this->items;
    }

    /**
     * Add an item to the collection.
     */
    public function addItem(WebhookReportItem $item): void
    {
        $this->items[] = $item;
    }
}
