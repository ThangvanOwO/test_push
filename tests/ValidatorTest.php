<?php

namespace SimpleLibrary\Tests;

use PHPUnit\Framework\TestCase;
use SimpleLibrary\Validator;

class ValidatorTest extends TestCase
{
    public function testIsValidEmail()
    {
        $this->assertTrue(Validator::isValidEmail('test@example.com'));
        $this->assertTrue(Validator::isValidEmail('user.name+tag@domain.co.uk'));
        $this->assertFalse(Validator::isValidEmail('invalid.email'));
        $this->assertFalse(Validator::isValidEmail('user@'));
        $this->assertFalse(Validator::isValidEmail('@domain.com'));
    }

    public function testIsValidUrl()
    {
        $this->assertTrue(Validator::isValidUrl('https://example.com'));
        $this->assertTrue(Validator::isValidUrl('http://test.org'));
        $this->assertTrue(Validator::isValidUrl('ftp://files.example.com'));
        $this->assertFalse(Validator::isValidUrl('not-a-url'));
        $this->assertFalse(Validator::isValidUrl('www.example.com'));
    }

    public function testIsValidPhone()
    {
        $this->assertTrue(Validator::isValidPhone('+1234567890'));
        $this->assertTrue(Validator::isValidPhone('1234567890'));
        $this->assertTrue(Validator::isValidPhone('+84987654321'));
        $this->assertFalse(Validator::isValidPhone('abc123'));
        $this->assertFalse(Validator::isValidPhone('123'));
    }

    public function testIsAlphaNumeric()
    {
        $this->assertTrue(Validator::isAlphaNumeric('abc123'));
        $this->assertTrue(Validator::isAlphaNumeric('OnlyLetters'));
        $this->assertTrue(Validator::isAlphaNumeric('12345'));
        $this->assertFalse(Validator::isAlphaNumeric('test_string'));
        $this->assertFalse(Validator::isAlphaNumeric('special-chars!'));
    }

    public function testIsValidDate()
    {
        $this->assertTrue(Validator::isValidDate('2024-01-15', 'Y-m-d'));
        $this->assertTrue(Validator::isValidDate('15/01/2024', 'd/m/Y'));
        $this->assertFalse(Validator::isValidDate('2024-13-45', 'Y-m-d'));
        $this->assertFalse(Validator::isValidDate('invalid-date', 'Y-m-d'));
        $this->assertFalse(Validator::isValidDate('2024/01/15', 'Y-m-d'));
    }

    public function testCheckPasswordStrength()
    {
        // Weak password
        $result = Validator::checkPasswordStrength('123');
        $this->assertEquals('Very Weak', $result['strength']);
        $this->assertEquals(0, $result['score']);

        // Medium password
        $result = Validator::checkPasswordStrength('Password1');
        $this->assertEquals('Medium', $result['strength']);
        $this->assertEquals(3, $result['score']);

        // Strong password
        $result = Validator::checkPasswordStrength('MySecurePassword123!');
        $this->assertEquals('Strong', $result['strength']);
        $this->assertEquals(5, $result['score']);
        $this->assertEmpty($result['feedback']);
    }
}