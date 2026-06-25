<?php

namespace MysteryInfo\YourBulkSms\Config;

use MysteryInfo\YourBulkSms\Exceptions\ValidationException;

class Config
{
    private array $settings;

    private array $defaults = [
        'sender' => null,
        'route' => null,
        'country' => null,
        'dlt_te_id' => null,
        'timeout' => 30.0,
        'base_url' => 'http://login.yourbulksms.com/api',
        'send_endpoint' => '/sendhttp.php',
        'international_endpoint' => '/global-smsapi.php',
        'balance_endpoint' => '/balance.php',
        'delivery_report_endpoint' => '/sendhttp-dlr.php',
        'default_response_format' => 'json',
    ];

    public function __construct(array $config = [])
    {
        $this->settings = array_merge($this->defaults, $config);

        if (empty($this->settings['authkey'])) {
            throw new ValidationException("The 'authkey' is required in configuration.");
        }
    }

    /**
     * Get a config setting.
     */
    public function get(string $key, $default = null)
    {
        return $this->settings[$key] ?? $default;
    }

    /**
     * Set a config setting.
     */
    public function set(string $key, $value): void
    {
        $this->settings[$key] = $value;
    }

    /**
     * Convert config settings to an array.
     */
    public function toArray(): array
    {
        return $this->settings;
    }
}
