<?php

/**
 * Example usage of the Simple Library
 * 
 * This file demonstrates how to use the Utility and Validator classes
 */

require_once __DIR__ . '/../vendor/autoload.php';

use SimpleLibrary\Utility;
use SimpleLibrary\Validator;

echo "=== Simple Library Examples ===\n\n";

// Utility Examples
echo "--- Utility Class Examples ---\n";

// String conversion
$snakeCase = 'hello_world_example';
$camelCase = Utility::toCamelCase($snakeCase);
echo "Snake case: {$snakeCase}\n";
echo "Camel case: {$camelCase}\n";

$upperCamelCase = 'HelloWorldExample';
$converted = Utility::toSnakeCase($upperCamelCase);
echo "Upper camel case: {$upperCamelCase}\n";
echo "To snake case: {$converted}\n\n";

// Random string generation
$randomString = Utility::generateRandomString(16);
echo "Random string (16 chars): {$randomString}\n\n";

// Array check
$indexedArray = [1, 2, 3, 4, 5];
$associativeArray = ['name' => 'John', 'age' => 30, 'city' => 'New York'];

echo "Indexed array: " . (Utility::isAssociativeArray($indexedArray) ? 'Associative' : 'Indexed') . "\n";
echo "Associative array: " . (Utility::isAssociativeArray($associativeArray) ? 'Associative' : 'Indexed') . "\n\n";

// String sanitization
$dirtyString = '  <script>alert("test")</script>  Hello   World   ';
$cleanString = Utility::sanitizeString($dirtyString);
echo "Dirty string: '{$dirtyString}'\n";
echo "Clean string: '{$cleanString}'\n\n";

// File size formatting
$sizes = [1024, 1048576, 1073741824, 1099511627776];
echo "File size formatting:\n";
foreach ($sizes as $size) {
    echo "{$size} bytes = " . Utility::formatFileSize($size) . "\n";
}

echo "\n--- Validator Class Examples ---\n";

// Email validation
$emails = ['test@example.com', 'invalid.email', 'user@domain.org'];
echo "Email validation:\n";
foreach ($emails as $email) {
    $isValid = Validator::isValidEmail($email) ? 'Valid' : 'Invalid';
    echo "'{$email}' - {$isValid}\n";
}
echo "\n";

// URL validation
$urls = ['https://example.com', 'http://test.org', 'not-a-url', 'ftp://files.example.com'];
echo "URL validation:\n";
foreach ($urls as $url) {
    $isValid = Validator::isValidUrl($url) ? 'Valid' : 'Invalid';
    echo "'{$url}' - {$isValid}\n";
}
echo "\n";

// Phone validation
$phones = ['+1234567890', '123-456-7890', 'abc123', '+84987654321'];
echo "Phone validation:\n";
foreach ($phones as $phone) {
    $isValid = Validator::isValidPhone($phone) ? 'Valid' : 'Invalid';
    echo "'{$phone}' - {$isValid}\n";
}
echo "\n";

// Alphanumeric check
$strings = ['abc123', 'test_string', 'OnlyLetters', '12345', 'special-chars!'];
echo "Alphanumeric check:\n";
foreach ($strings as $string) {
    $isAlphaNum = Validator::isAlphaNumeric($string) ? 'Yes' : 'No';
    echo "'{$string}' - Alphanumeric: {$isAlphaNum}\n";
}
echo "\n";

// Date validation
$dates = ['2024-01-15', '2024/01/15', '15-01-2024', 'invalid-date'];
echo "Date validation (Y-m-d format):\n";
foreach ($dates as $date) {
    $isValid = Validator::isValidDate($date) ? 'Valid' : 'Invalid';
    echo "'{$date}' - {$isValid}\n";
}
echo "\n";

// Password strength check
$passwords = ['123', 'password', 'Password1', 'MySecurePassword123!'];
echo "Password strength check:\n";
foreach ($passwords as $password) {
    $result = Validator::checkPasswordStrength($password);
    echo "Password: '{$password}'\n";
    echo "Strength: {$result['strength']} (Score: {$result['score']}/5)\n";
    if (!empty($result['feedback'])) {
        echo "Feedback:\n";
        foreach ($result['feedback'] as $feedback) {
            echo "  - {$feedback}\n";
        }
    }
    echo "\n";
}

echo "=== End of Examples ===\n";