<?php

namespace MysteryInfo\YourBulkSms\Support;

use DateTimeInterface;

class Helpers
{
    /**
     * Normalize mobiles input to a comma-separated string.
     */
    public static function normalizeMobiles($mobiles): string
    {
        if (is_array($mobiles)) {
            return implode(',', array_map('trim', $mobiles));
        }

        return trim($mobiles);
    }

    /**
     * Normalize schedule date to Y-m-d H:i:s format.
     */
    public static function normalizeScheduleTime($scheduleAt): string
    {
        if ($scheduleAt instanceof DateTimeInterface) {
            return $scheduleAt->format('Y-m-d H:i:s');
        }

        return date('Y-m-d H:i:s', strtotime($scheduleAt));
    }
}
