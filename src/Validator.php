<?php

namespace SimpleLibrary;

/**
 * Validation helper class
 */
class Validator
{
    /**
     * Validate email address
     *
     * @param string $email
     * @return bool
     */
    public static function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validate URL
     *
     * @param string $url
     * @return bool
     */
    public static function isValidUrl(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Validate phone number (simple pattern)
     *
     * @param string $phone
     * @return bool
     */
    public static function isValidPhone(string $phone): bool
    {
        $pattern = '/^[\+]?[1-9][\d]{0,15}$/';
        return preg_match($pattern, preg_replace('/\D/', '', $phone));
    }

    /**
     * Check if string contains only letters and numbers
     *
     * @param string $string
     * @return bool
     */
    public static function isAlphaNumeric(string $string): bool
    {
        return ctype_alnum($string);
    }

    /**
     * Validate date format
     *
     * @param string $date
     * @param string $format
     * @return bool
     */
    public static function isValidDate(string $date, string $format = 'Y-m-d'): bool
    {
        $dateTime = \DateTime::createFromFormat($format, $date);
        return $dateTime && $dateTime->format($format) === $date;
    }

    /**
     * Check password strength
     *
     * @param string $password
     * @param int $minLength
     * @return array
     */
    public static function checkPasswordStrength(string $password, int $minLength = 8): array
    {
        $score = 0;
        $feedback = [];

        // Check length
        if (strlen($password) >= $minLength) {
            $score += 1;
        } else {
            $feedback[] = "Password should be at least {$minLength} characters long";
        }

        // Check for lowercase
        if (preg_match('/[a-z]/', $password)) {
            $score += 1;
        } else {
            $feedback[] = "Password should contain lowercase letters";
        }

        // Check for uppercase
        if (preg_match('/[A-Z]/', $password)) {
            $score += 1;
        } else {
            $feedback[] = "Password should contain uppercase letters";
        }

        // Check for numbers
        if (preg_match('/[0-9]/', $password)) {
            $score += 1;
        } else {
            $feedback[] = "Password should contain numbers";
        }

        // Check for special characters
        if (preg_match('/[^a-zA-Z0-9]/', $password)) {
            $score += 1;
        } else {
            $feedback[] = "Password should contain special characters";
        }

        $strength = 'Very Weak';
        if ($score >= 4) $strength = 'Strong';
        elseif ($score >= 3) $strength = 'Medium';
        elseif ($score >= 2) $strength = 'Weak';

        return [
            'score' => $score,
            'strength' => $strength,
            'feedback' => $feedback
        ];
    }
}