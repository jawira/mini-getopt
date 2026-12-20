<?php declare(strict_types=1);

namespace Jawira\MiniGetoptTests;

use Jawira\MiniGetopt\MiniGetoptException;
use Jawira\MiniGetopt\OptionalValue;
use Jawira\MiniGetopt\Validator;
use Jawira\MiniGetopt\Value;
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
#[CoversMethod(OptionalValue::class, 'getSeparator')]
#[CoversMethod(Value::class, 'getShortOption')]
#[CoversMethod(Validator::class, 'isEmptyString')]
#[CoversMethod(Validator::class, 'isNotEmptyString')]
#[CoversMethod(Validator::class, 'isShortOption')]
#[CoversMethod(Validator::class, 'isShortOrLong')]
#[CoversMethod(Value::class, '__construct')]
#[CoversMethod(Value::class, 'getLongOption')]
#[CoversMethod(Validator::class, 'isLongOption')]
#[CoversMethod(Value::class, 'getDescription')]
#[CoversMethod(Value::class, 'getDocNames')]
#[CoversMethod(OptionalValue::class, 'getDocTemplate')]
class OptionalValueTest extends TestCase
{
    /**
     * @param mixed $shortOption
     * @param mixed $expected
     */
    #[TestDox('Short option $shortOption becomes $expected in getopt()')]
    #[DataProvider('getShortOptionProvider')]
    public function testGetShortOption($shortOption, $expected)
    {
        $noValue = new OptionalValue($shortOption, '');
        $actual = $noValue->getShortOption();

        $this->assertSame($expected, $actual);
    }

    public static function getShortOptionProvider(): array
    {
        return [
            ['x', 'x::'],
            ['A', 'A::'],
            ['1', '1::'],
            ['Z', 'Z::'],
            ['9', '9::'],
        ];
    }

    /**
     * @param mixed $longOption
     * @param mixed $expected
     */
    #[TestDox('Long option $longOption becomes $expected in getopt()')]
    #[DataProvider('getLongOptionProvider')]
    public function testGetLongOption($longOption, $expected)
    {
        $noValue = new OptionalValue('', $longOption);
        $actual = $noValue->getLongOption();

        $this->assertSame($expected, $actual);
    }

    public static function getLongOptionProvider(): array
    {
        return [
            ['help', 'help::'],
            ['HELP', 'HELP::'],
            ['007', '007::'],
            ['ab', 'ab::'],
            ['camelCase', 'camelCase::'],
            ['option2', 'option2::'],
        ];
    }

    /**
     * @param mixed $description
     * @param mixed $expected
     */
    #[TestDox('Description $description becomes $expected in getopt()')]
    #[DataProvider('getDescriptionProvider')]
    public function testGetDescription($description = 'hello', $expected = 'hello')
    {
        $noValue = new OptionalValue('d', 'dummy', $description);
        $actual = $noValue->getDescription();

        $this->assertSame($expected, $actual);
    }

    public static function getDescriptionProvider()
    {
        return [
            ['', ''],
            ['Hello world', 'Hello world'],
            ['  spaces kept  ', '  spaces kept  '],
            ['Ünïcödé ✓', 'Ünïcödé ✓'],
            ["Multi\nline", "Multi\nline"],
        ];
    }

    /**
     * @param mixed $shortName
     * @param mixed $longName
     * @param mixed $description
     * @param mixed $expected
     */
    #[TestDox('Options $shortName and $longName are displayed as $expected')]
    #[DataProvider('getDocNamesProvider')]
    public function testGetDocNames($shortName = 'd', $longName = 'dummy', $description = '', $expected = '-d --dummy')
    {
        $noValue = new OptionalValue($shortName, $longName, $description);
        $actual = $noValue->getDocNames();

        $this->assertSame($expected, $actual);
    }

    public static function getDocNamesProvider()
    {
        return [
            ['h', 'help', '', '-h --help=[value]'],
            ['h', '', '', '-h=[value]'],
            ['', 'help', '', '   --help=[value]'],
            ['1', '007', 'Description is not displayed', '-1 --007=[value]'],
            ['', 'ab', '', '   --ab=[value]'],
        ];
    }

    /**
     * @param mixed $shortOption
     */
    #[TestDox('Short option $shortOption is invalid')]
    #[DataProvider('invalidShortOptionProvider')]
    public function testInvalidShortOption($shortOption)
    {
        $this->expectException(MiniGetoptException::class);
        $this->expectExceptionMessage('Invalid short option');

        new OptionalValue($shortOption);
    }

    public static function invalidShortOptionProvider(): array
    {
        return [
            [','],
            ['dummy'],
            [':'],
            ['('],
            ['è'],
            ['55'],
            ['%'],
            ['£'],
            [' '],
            ['-'],
            ['_'],
            ["\t"],
            ["\n"],
            ['a '],
            [' a'],
        ];
    }

    /**
     * @param mixed $longOption
     */
    #[TestDox('Long option $longOption is invalid')]
    #[DataProvider('invalidLongOptionProvider')]
    public function testInvalidLongOption($longOption)
    {
        $this->expectException(MiniGetoptException::class);
        $this->expectExceptionMessage('Invalid long option');

        new OptionalValue('', $longOption);
    }

    public static function invalidLongOptionProvider(): array
    {
        return [
            ['a'],
            [';'],
            [';;;;'],
            ['qsdfùqdsf'],
            [',hello'],
            ['hello?'],
            ['@@'],
            ['<qsdf'],
            ['my-option'],
            ['my_option'],
            ['with space'],
            [' help'],
            ['help '],
            ['--help'],
            ['help:'],
            ['help='],
        ];
    }

    #[TestDox('No short nor long option provided')]
    public function testInvalidLongOrShortOption()
    {
        $this->expectException(MiniGetoptException::class);
        $this->expectExceptionMessage('You should define at least short option or long option');

        new OptionalValue();
    }

    #[TestDox('Short option is not affected by long option')]
    public function testShortOptionWithLongOption(): void
    {
        $value = new OptionalValue('x', 'extra');

        $this->assertSame('x::', $value->getShortOption());
        $this->assertSame('extra::', $value->getLongOption());
    }

    #[TestDox('Description is empty by default')]
    public function testDefaultDescription(): void
    {
        $this->assertSame('', (new OptionalValue('x'))->getDescription());
    }

    #[TestDox('Invalid short option is reported even when long option is valid')]
    public function testInvalidShortWithValidLong(): void
    {
        $this->expectException(MiniGetoptException::class);
        $this->expectExceptionMessage('Invalid short option');

        new OptionalValue('xx', 'valid');
    }

    #[TestDox('Invalid long option is reported even when short option is valid')]
    public function testValidShortWithInvalidLong(): void
    {
        $this->expectException(MiniGetoptException::class);
        $this->expectExceptionMessage('Invalid long option');

        new OptionalValue('x', 'in-valid');
    }

    /**
     * @param mixed $shortName
     * @param mixed $longName
     * @param mixed $placeholder
     * @param mixed $expected
     */
    #[TestDox('Placeholder $placeholder is displayed as $expected')]
    #[DataProvider('getDocNamesWithPlaceholderProvider')]
    public function testGetDocNamesWithPlaceholder($shortName, $longName, $placeholder, $expected)
    {
        $value = new OptionalValue($shortName, $longName, '', $placeholder);

        $this->assertSame($expected, $value->getDocNames());
    }

    public static function getDocNamesWithPlaceholderProvider(): array
    {
        return [
            ['f', 'format', 'png|gif|svg', '-f --format=[png|gif|svg]'],
            ['f', '', 'file', '-f=[file]'],
            ['', 'format', 'type', '   --format=[type]'],
            ['f', 'format', '', '-f --format=[]'],
        ];
    }
}
