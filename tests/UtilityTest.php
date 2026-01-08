<?php

namespace SimpleLibrary\Tests;

use PHPUnit\Framework\TestCase;
use SimpleLibrary\Utility;

class UtilityTest extends TestCase
{
    public function testToCamelCase()
    {
        $this->assertEquals('helloWorld', Utility::toCamelCase('hello_world'));
        $this->assertEquals('testString', Utility::toCamelCase('test_string'));
        $this->assertEquals('simpleTest', Utility::toCamelCase('simple-test', '-'));
    }

    public function testToSnakeCase()
    {
        $this->assertEquals('hello_world', Utility::toSnakeCase('HelloWorld'));
        $this->assertEquals('test_string', Utility::toSnakeCase('TestString'));
        $this->assertEquals('simple_test', Utility::toSnakeCase('SimpleTest'));
    }

    public function testGenerateRandomString()
    {
        $randomString = Utility::generateRandomString(10);
        $this->assertEquals(10, strlen($randomString));
        
        $customChars = Utility::generateRandomString(5, 'abc');
        $this->assertEquals(5, strlen($customChars));
        $this->assertMatchesRegularExpression('/^[abc]+$/', $customChars);
    }

    public function testIsAssociativeArray()
    {
        $this->assertFalse(Utility::isAssociativeArray([]));
        $this->assertFalse(Utility::isAssociativeArray([1, 2, 3]));
        $this->assertTrue(Utility::isAssociativeArray(['name' => 'John']));
        $this->assertTrue(Utility::isAssociativeArray([1 => 'first', 3 => 'third']));
    }

    public function testSanitizeString()
    {
        $this->assertEquals('Hello World', Utility::sanitizeString('<p>Hello   World</p>'));
        $this->assertEquals('Test String', Utility::sanitizeString('  Test    String  '));
        $this->assertEquals('Clean Text', Utility::sanitizeString('<script>alert("test")</script>Clean Text'));
    }

    public function testFormatFileSize()
    {
        $this->assertEquals('1.00 KB', Utility::formatFileSize(1024));
        $this->assertEquals('1.00 MB', Utility::formatFileSize(1048576));
        $this->assertEquals('1.50 KB', Utility::formatFileSize(1536));
        $this->assertEquals('500.00 B', Utility::formatFileSize(500));
    }
}