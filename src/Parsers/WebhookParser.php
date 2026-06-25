<?php

namespace MysteryInfo\YourBulkSms\Parsers;

use MysteryInfo\YourBulkSms\DTO\WebhookReportCollection;
use MysteryInfo\YourBulkSms\DTO\WebhookReportItem;
use MysteryInfo\YourBulkSms\Exceptions\WebhookParseException;

class WebhookParser
{
    /**
     * Parse incoming webhook data into WebhookReportCollection.
     *
     * @param array|string $payload The raw payload (e.g. $_GET, $_POST, $_REQUEST, or JSON string)
     * @throws WebhookParseException
     */
    public static function parse($payload): WebhookReportCollection
    {
        $collection = new WebhookReportCollection();

        if (empty($payload)) {
            return $collection;
        }

        $data = null;

        // 1. Raw JSON string or JSON body
        if (is_string($payload)) {
            $trimmed = trim($payload);
            if (($trimmed[0] === '{' || $trimmed[0] === '[') && $decoded = json_decode($trimmed, true)) {
                $data = $decoded;
            } else {
                // Try query parsing if it looks like a query string
                parse_str($payload, $parsed);
                if (!empty($parsed)) {
                    $data = $parsed;
                }
            }
        } elseif (is_array($payload)) {
            $data = $payload;
        }

        if (!$data) {
            throw new WebhookParseException("Failed to identify webhook format from the payload.");
        }

        // 2. Check if it's the $_REQUEST['data'] variant (Variant B - JSON string inside array key 'data')
        if (isset($data['data']) && is_string($data['data'])) {
            $decodedJson = json_decode($data['data'], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decodedJson)) {
                $data = $decodedJson;
            }
        }

        // 3. Process the resolved data
        // Case B: Array of reports (JSON Array from POST payload)
        if (is_array($data) && isset($data[0]) && is_array($data[0])) {
            foreach ($data as $requestGroup) {
                $requestId = $requestGroup['requestId'] ?? null;
                $userId = $requestGroup['userId'] ?? null;
                $senderId = $requestGroup['senderId'] ?? null;
                $reports = $requestGroup['report'] ?? [];

                if (is_array($reports)) {
                    foreach ($reports as $rep) {
                        $collection->addItem(new WebhookReportItem([
                            'requestId' => $requestId,
                            'userId' => $userId,
                            'senderId' => $senderId,
                            'number' => $rep['number'] ?? null,
                            'status' => $rep['status'] ?? null,
                            'description' => $rep['desc'] ?? null,
                            'date' => $rep['date'] ?? null,
                            'raw' => $rep,
                        ]));
                    }
                }
            }
            return $collection;
        }

        // Case A: Query string format (Single DLR query-string style)
        // Check if common keys exist
        $hasQueryKeys = isset($data['requestId']) || isset($data['userId']) || isset($data['status']);
        if ($hasQueryKeys) {
            // Normalizing date from timestamp if it is numerical
            $date = $data['date'] ?? null;
            if ($date && is_numeric($date)) {
                // If it is in milliseconds (like 13 chars), convert to seconds
                if (strlen($date) === 13) {
                    $date = (string) floor($date / 1000);
                }
                if (strlen($date) === 10) {
                    $date = date('Y-m-d H:i:s', (int) $date);
                }
            }

            $collection->addItem(new WebhookReportItem([
                'requestId' => $data['requestId'] ?? null,
                'userId' => $data['userId'] ?? null,
                'senderId' => $data['senderId'] ?? null,
                'number' => $data['number'] ?? null,
                'status' => $data['status'] ?? null,
                'description' => $data['desc'] ?? null,
                'date' => $date,
                'raw' => $data,
            ]));

            return $collection;
        }

        // If no matching signature is found, check if it is a list of WebhookReportItems or similar structure
        throw new WebhookParseException("Incompatible webhook structure: missing required request identifiers.");
    }
}
