<?php

namespace SimpleLibrary;

/**
 * A simple utility class with common helper methods
 */
class Utility
{
    /**
     * Convert string to camelCase
     *
     * @param string $string
     * @param string $separator
     * @return string
     */
    public static function toCamelCase(string $string, string $separator = '_'): string
    {
        $parts = explode($separator, strtolower($string));
        $camelCase = array_shift($parts);
        
        foreach ($parts as $part) {
            $camelCase .= ucfirst($part);
        }
        
        return $camelCase;
    }

    /**
     * Convert string to snake_case
     *
     * @param string $string
     * @return string
     */
    public static function toSnakeCase(string $string): string
    {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $string));
    }

    /**
     * Generate a random string of specified length
     *
     * @param int $length
     * @param string $characters
     * @return string
     */
    public static function generateRandomString(int $length = 10, string $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'): string
    {
        $randomString = '';
        $maxIndex = strlen($characters) - 1;
        
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $maxIndex)];
        }
        
        return $randomString;
    }

    /**
     * Check if array is associative
     *
     * @param array $array
     * @return bool
     */
    public static function isAssociativeArray(array $array): bool
    {
        if (empty($array)) {
            return false;
        }
        
        return array_keys($array) !== range(0, count($array) - 1);
    }

    /**
     * Clean and sanitize string
     *
     * @param string $string
     * @return string
     */
    public static function sanitizeString(string $string): string
    {
        // Remove HTML tags
        $string = strip_tags($string);
        
        // Remove extra whitespace
        $string = trim($string);
        $string = preg_replace('/\s+/', ' ', $string);
        
        return $string;
    }

    /**
     * Format file size in human readable format
     *
     * @param int $bytes
     * @param int $precision
     * @return string
     */
    public static function formatFileSize(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}