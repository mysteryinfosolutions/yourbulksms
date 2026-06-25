<?php

namespace MysteryInfo\YourBulkSms\Parsers;

use MysteryInfo\YourBulkSms\Support\ResponseCode;

class ResponseParser
{
    /**
     * Parse raw API response body into normalized parts.
     *
     * Returns an array with keys:
     * - success (bool)
     * - code (string|null)
     * - message (string|null)
     * - data (mixed)
     */
    public static function parse(string $body): array
    {
        $body = trim($body);

        // Attempt to parse as JSON first
        $decoded = json_decode($body, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $code = null;
            foreach (['code', 'status', 'response', 'responseCode', 'response_code'] as $key) {
                if (isset($decoded[$key])) {
                    $code = (string) $decoded[$key];
                    break;
                }
            }

            // Fallback: check if the first element or values contain codes
            if ($code === null) {
                foreach ($decoded as $val) {
                    if (is_scalar($val) && preg_match('/^\d{3}$/', trim($val))) {
                        $code = trim($val);
                        break;
                    }
                }
            }

            $message = null;
            foreach (['message', 'desc', 'description', 'msg', 'status_description'] as $key) {
                if (isset($decoded[$key])) {
                    $message = (string) $decoded[$key];
                    break;
                }
            }

            if ($code !== null) {
                $success = ResponseCode::isSuccess($code);
                if (!$message) {
                    $message = ResponseCode::message($code);
                }
            } else {
                $success = true; // Assume success if valid JSON but no failed code found
                $message = 'JSON payload accepted';
            }

            return [
                'success' => $success,
                'code' => $code,
                'message' => $message,
                'data' => $decoded,
            ];
        }

        // Plain text response handling
        // Check if the body itself is a 3-digit code or contains it
        $code = null;
        if (preg_match('/^(0\d{2})\b/', $body, $matches)) {
            $code = $matches[1];
        } elseif (preg_match('/\b(0\d{2})\b/', $body, $matches)) {
            $code = $matches[1];
        }

        if ($code !== null) {
            return [
                'success' => ResponseCode::isSuccess($code),
                'code' => $code,
                'message' => ResponseCode::message($code),
                'data' => $body,
            ];
        }

        // Catch-all fallback
        return [
            'success' => false,
            'code' => null,
            'message' => $body,
            'data' => $body,
        ];
    }
}
