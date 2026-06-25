<?php

namespace MysteryInfo\YourBulkSms\Support;

class Route
{
    public const PROMOTIONAL = 1;
    public const TRANSACTIONAL = 2;
    public const CBIS_TRANS = 3;
    public const UNI_TRANS = 4;
    public const TELSPIES_TRANS = 5;
    public const OTP = 6;

    /**
     * Map of route names to IDs.
     */
    public static array $routes = [
        'Promotional' => self::PROMOTIONAL,
        'Transactional' => self::TRANSACTIONAL,
        'CBIS Trans' => self::CBIS_TRANS,
        'Uni Trans' => self::UNI_TRANS,
        'Telspies Trans' => self::TELSPIES_TRANS,
        'OTP' => self::OTP,
    ];

    /**
     * Get route ID by name.
     */
    public static function getId(string $name): ?int
    {
        return self::$routes[$name] ?? null;
    }

    /**
     * Get route name by ID.
     */
    public static function getName(int $id): ?string
    {
        return array_search($id, self::$routes, true) ?: null;
    }
}
