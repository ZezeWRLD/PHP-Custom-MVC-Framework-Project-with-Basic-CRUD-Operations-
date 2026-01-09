<?php

namespace core;
class Validator
{
    /**
     * Validate string length
     */
    public static function string(string $value, int $min = 1, $max = INF): bool
    {
        if (!is_string($value)) {
            return false;
        }

        $value = trim($value);
        $length = strlen($value);

        return $length >= $min && $length <= $max;
    }

    /**
     * Validate email format
     */
    public static function email(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validate numeric value
     */
    public static function numeric($value, $min = null, $max = null): bool
    {
        if (!is_numeric($value)) {
            return false;
        }

        if ($min !== null && $value < $min) {
            return false;
        }

        if ($max !== null && $value > $max) {
            return false;
        }

        return true;
    }

    /**
     * Check if value is not empty
     */
    public static function required($value): bool
    {
        if (is_string($value)) {
            return trim($value) !== '';
        }

        if (is_array($value)) {
            return !empty($value);
        }

        return !empty($value);
    }
}