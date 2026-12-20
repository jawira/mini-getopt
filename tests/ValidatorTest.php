<?php declare(strict_types=1);

namespace Jawira\MiniGetoptTests;

use Jawira\MiniGetopt\Validator;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2018-2026 Jawira Portugal
 */
#[CoversMethod(Validator::class, 'isEmptyString')]
#[CoversMethod(Validator::class, 'isNotEmptyString')]
#[CoversMethod(Validator::class, 'isShortOption')]
#[CoversMethod(Validator::class, 'isLongOption')]
#[CoversMethod(Validator::class, 'isShortOrLong')]
class ValidatorTest extends TestCase
{
    #[TestDox('The value "$value" is empty string')]
    public function testIsEmptyString()
    {
        $this->assertTrue(Validator::isEmptyString(''));
        $this->assertFalse(Validator::isNotEmptyString(''));
    }

    /**
     * @param mixed $value
     */
    #[TestDox('The value "$value" is not considered empty string')]
    #[DataProvider('isNotEmptyStringProvider')]
    public function testIsEmptyStringIsFalse($value)
    {
        $this->assertFalse(Validator::isEmptyString($value));
    }

    /**
     * @param mixed $value
     */
    #[TestDox('The value "$value" is not empty string')]
    #[DataProvider('isNotEmptyStringProvider')]
    public function testIsNotEmptyString($value)
    {
        $this->assertTrue(Validator::isNotEmptyString($value));
    }

    public static function isNotEmptyStringProvider()
    {
        return [
            [' '],
            ['yes'],
            ['0'],
            ["\t"],
            ["\n"],
            ["\0"],
            ['false'],
            ['null'],
        ];
    }

    /**
     * @param mixed $value
     * @param mixed $expected
     */
    #[TestDox('The value "$value" is a short option')]
    #[DataProvider('isShortOptionProvider')]
    public function testIsShortOption($value, $expected)
    {
        $result = Validator::isShortOption($value);
        $this->assertIsBool($result);
        $this->assertSame($result, $expected);
    }

    public static function isShortOptionProvider()
    {
        return [
            ['A', true],
            ['u', true],
            ['0', true],
            ['5', true],
            [' ', false],
            ['ù', false],
            ['µ', false],
            ['Σ', false],
            ['ص', false],
            ["\t", false],
            ["\n", false],
            ['', false],
            ['  ', false],
            ['xxx', false],
            ['z', true],
            ['Z', true],
            ['9', true],
            ['-', false],
            ['_', false],
            [':', false],
            ['?', false],
            ['=', false],
            ["\0", false],
            ['a ', false],
            [' a', false],
            ['ab', false],
        ];
    }

    /**
     * @param mixed $value
     * @param mixed $expected
     */
    #[TestDox('The value "$value" is a long option')]
    #[DataProvider('isLongOptionProvider')]
    public function testIsLongOption($value, $expected)
    {
        $result = Validator::isLongOption($value);
        $this->assertIsBool($result);
        $this->assertSame($result, $expected);
    }

    public static function isLongOptionProvider()
    {
        return [
            [' ', false],
            ['x', false],
            ['ù', false],
            ['µ', false],
            ['u', false],
            ['u', false],
            ['0', false],
            ['Σ', false],
            ['ص', false],
            ["\t", false],
            ["\n", false],
            ['', false],
            ['  ', false],
            ['xxx', true],
            ['12', true],
            ['hello', true],
            ['ab', true],
            ['HELLO', true],
            ['camelCase', true],
            ['option2', true],
            ['my-option', false],
            ['my_option', false],
            ['my option', false],
            ['--help', false],
            ['help:', false],
            ['help::', false],
            ['help=', false],
            [' help', false],
            ['help ', false],
            ["help\n", false],
            ['héllo', false],
            ["he\0llo", false],
        ];
    }

    /**
     * @param mixed $short
     * @param mixed $long
     * @param mixed $expected
     */
    #[TestDox('At least one of "$short" or "$long" is a valid option')]
    #[DataProvider('isShortOrLongProvider')]
    public function testIsShortOrLong($short, $long, $expected)
    {
        $result = Validator::isShortOrLong($short, $long);
        $this->assertIsBool($result);
        $this->assertSame($result, $expected);
    }

    public static function isShortOrLongProvider()
    {
        return [
            ['a', 'qsdf', true],
            ['a', '', true],
            ['5', '', true],
            ['5', 'qsdfqsdf', true],
            ['', 'qsdfqsdf', true],
            ['X', 'sssss', true],
            ['', 'help', true],
            ['h', 'help', true],
            ['y', 'yes', true],
            ['', '456', true],
            ['', '', false],
            ['', 'Σ', false],
            ['Σ', '', false],
            ['', 'ص', false],
            ['a', 'x', true],
            ['ab', 'help', true],
            ['-', 'help', true],
            ['ab', 'x', false],
            ['-', '--', false],
            ['help', '', false],
            ['', 'h', false],
            [' ', '  ', false],
        ];
    }
}
