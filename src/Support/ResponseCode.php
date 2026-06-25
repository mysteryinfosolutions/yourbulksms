<?php

namespace MysteryInfo\YourBulkSms\Support;

class ResponseCode
{
    private static array $codes = [
        '001' => ['status' => 'success', 'description' => 'Campaigning is successful'],
        '002' => ['status' => 'failed', 'description' => 'Invalid username & password'],
        '003' => ['status' => 'failed', 'description' => 'Provide correct RouteId'],
        '004' => ['status' => 'failed', 'description' => 'Provide Sender-ID'],
        '005' => ['status' => 'failed', 'description' => 'No Message Found'],
        '006' => ['status' => 'failed', 'description' => 'Schedule date & time less than current time'],
        '007' => ['status' => 'failed', 'description' => 'Wrong date and time format'],
        '008' => ['status' => 'failed', 'description' => 'Invalid Mobile Number'],
        '009' => ['status' => 'failed', 'description' => 'Insufficient credit'],
        '010' => ['status' => 'failed', 'description' => 'Parent has less balance'],
        '011' => ['status' => 'failed', 'description' => 'Campaign has failed'],
        '015' => ['status' => 'success', 'description' => 'Report found successfully'],
        '016' => ['status' => 'failed', 'description' => 'Wrong Message-Id'],
        '017' => ['status' => 'failed', 'description' => 'Wrong Username & Password'],
        '018' => ['status' => 'failed', 'description' => 'Parameter should not be blank'],
        '020' => ['status' => 'success', 'description' => 'Structure / request accepted'],
        '021' => ['status' => 'failed', 'description' => 'Provide userid route-id'],
        '022' => ['status' => 'failed', 'description' => 'Provide userid & password'],
        '023' => ['status' => 'failed', 'description' => 'Parameter should not be blank'],
    ];

    /**
     * Get the human-readable message for a response code.
     */
    public static function message(string $code): string
    {
        $normalizedCode = str_pad($code, 3, '0', STR_PAD_LEFT);
        return self::$codes[$normalizedCode]['description'] ?? 'Unknown response code';
    }

    /**
     * Determine if a response code indicates success.
     */
    public static function isSuccess(string $code): bool
    {
        $normalizedCode = str_pad($code, 3, '0', STR_PAD_LEFT);
        return isset(self::$codes[$normalizedCode]) && self::$codes[$normalizedCode]['status'] === 'success';
    }

    /**
     * Get the metadata (status and description) for a response code.
     */
    public static function meta(string $code): ?array
    {
        $normalizedCode = str_pad($code, 3, '0', STR_PAD_LEFT);
        return self::$codes[$normalizedCode] ?? null;
    }
}
