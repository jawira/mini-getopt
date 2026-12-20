<?php declare(strict_types=1);

namespace Jawira\MiniGetoptTests;

use Jawira\MiniGetopt\MiniGetopt;
use Jawira\MiniGetopt\MiniGetoptException;
use Jawira\MiniGetopt\NoValue;
use Jawira\MiniGetopt\OptionalValue;
use Jawira\MiniGetopt\RequiredValue;
use Jawira\MiniGetopt\Validator;
use Jawira\MiniGetopt\Value;
use PHPUnit\Framework\Attributes\CoversMethod;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

use function str_repeat;

use const PHP_EOL;

/**
 * Tests for MiniGetopt methods that do not depend on the command line.
 *
 * `getopt()` reads the arguments of the running process, it is tested with Behat (see features/ directory).
 *
 * @internal
 *
 * @author Jawira Portugal <dev@tugal.be>
 * @copyright © 2018-2026 Jawira Portugal
 */
#[CoversMethod(MiniGetopt::class, 'addRequired')]
#[CoversMethod(MiniGetopt::class, 'addOptional')]
#[CoversMethod(MiniGetopt::class, 'addNoValue')]
#[CoversMethod(MiniGetopt::class, 'getOption')]
#[CoversMethod(MiniGetopt::class, 'doc')]
#[CoversMethod(MiniGetopt::class, 'assembleUsage')]
#[CoversMethod(MiniGetopt::class, 'assembleOptions')]
#[CoversMethod(NoValue::class, '__construct')]
#[CoversMethod(NoValue::class, 'getDocTemplate')]
#[CoversMethod(OptionalValue::class, 'getDocTemplate')]
#[CoversMethod(RequiredValue::class, 'getDocTemplate')]
#[CoversMethod(Value::class, '__construct')]
#[CoversMethod(Value::class, 'getDescription')]
#[CoversMethod(Value::class, 'getDocNames')]
#[CoversMethod(Validator::class, 'isEmptyString')]
#[CoversMethod(Validator::class, 'isNotEmptyString')]
#[CoversMethod(Validator::class, 'isShortOption')]
#[CoversMethod(Validator::class, 'isLongOption')]
#[CoversMethod(Validator::class, 'isShortOrLong')]
class MiniGetoptTest extends TestCase
{
    #[TestDox('addRequired() returns the same instance')]
    public function testAddRequiredIsFluent(): void
    {
        $mg = new MiniGetopt();

        $this->assertSame($mg, $mg->addRequired('a', 'alpha'));
    }

    #[TestDox('addOptional() returns the same instance')]
    public function testAddOptionalIsFluent(): void
    {
        $mg = new MiniGetopt();

        $this->assertSame($mg, $mg->addOptional('a', 'alpha'));
    }

    #[TestDox('addNoValue() returns the same instance')]
    public function testAddNoValueIsFluent(): void
    {
        $mg = new MiniGetopt();

        $this->assertSame($mg, $mg->addNoValue('a', 'alpha'));
    }

    /**
     * @param callable(MiniGetopt): MiniGetopt $add
     */
    #[TestDox('Invalid option is rejected: $_dataName')]
    #[DataProvider('invalidOptionProvider')]
    public function testInvalidOptionIsRejected(callable $add, string $message): void
    {
        $this->expectException(MiniGetoptException::class);
        $this->expectExceptionMessage($message);

        $add(new MiniGetopt());
    }

    public static function invalidOptionProvider(): array
    {
        $noName = 'You should define at least short option or long option';

        return [
            'required without name' => [static fn (MiniGetopt $mg) => $mg->addRequired(), $noName],
            'optional without name' => [static fn (MiniGetopt $mg) => $mg->addOptional(), $noName],
            'no value without name' => [static fn (MiniGetopt $mg) => $mg->addNoValue(), $noName],
            'required with invalid short' => [static fn (MiniGetopt $mg) => $mg->addRequired('-'), 'Invalid short option'],
            'optional with invalid short' => [static fn (MiniGetopt $mg) => $mg->addOptional('ab'), 'Invalid short option'],
            'no value with invalid short' => [static fn (MiniGetopt $mg) => $mg->addNoValue(':'), 'Invalid short option'],
            'required with invalid long' => [static fn (MiniGetopt $mg) => $mg->addRequired('', 'my-option'), 'Invalid long option'],
            'optional with invalid long' => [static fn (MiniGetopt $mg) => $mg->addOptional('', 'x'), 'Invalid long option'],
            'no value with invalid long' => [static fn (MiniGetopt $mg) => $mg->addNoValue('n', 'no value'), 'Invalid long option'],
        ];
    }

    #[TestDox('getOption() needs a valid short or long option: "$short" "$long"')]
    #[DataProvider('getOptionWithoutValidNameProvider')]
    public function testGetOptionWithoutValidName(string $short, string $long): void
    {
        $this->expectException(MiniGetoptException::class);
        $this->expectExceptionMessage('You should define at least short option or long option');

        (new MiniGetopt())->getOption($short, $long);
    }

    public static function getOptionWithoutValidNameProvider(): array
    {
        return [
            ['', ''],
            ['ab', ''],
            ['', 'x'],
            ['-', '--'],
        ];
    }

    #[TestDox('doc() is empty when nothing is defined')]
    public function testDocEmpty(): void
    {
        $this->assertSame('', (new MiniGetopt())->doc());
    }

    #[TestDox('doc() with description only')]
    public function testDocDescriptionOnly(): void
    {
        $expected = 'My command.'.PHP_EOL.PHP_EOL;

        $this->assertSame($expected, (new MiniGetopt())->doc('My command.'));
    }

    #[TestDox('doc() with usages only')]
    public function testDocUsagesOnly(): void
    {
        $expected = 'Usage:'.PHP_EOL
            .'  cmd -a'.PHP_EOL
            .'  cmd --bbb'.PHP_EOL
            .PHP_EOL;

        $this->assertSame($expected, (new MiniGetopt())->doc('', ['cmd -a', 'cmd --bbb']));
    }

    #[TestDox('doc() with options only')]
    public function testDocOptionsOnly(): void
    {
        $mg = new MiniGetopt();
        $mg->addRequired('r', 'required', 'This is a required option')
            ->addOptional('o', 'optional', 'This is an optional option')
            ->addNoValue('n', 'novalue', 'This has no value')
        ;

        $expected = 'Options:'.PHP_EOL
            .'  -r --required=<value>  This is a required option'.PHP_EOL
            .'  -o --optional=[value]  This is an optional option'.PHP_EOL
            .'  -n --novalue           This has no value'.PHP_EOL
            .PHP_EOL;

        $this->assertSame($expected, $mg->doc());
    }

    #[TestDox('doc() with description, usages, placeholders, short-only and long-only options')]
    public function testDocFull(): void
    {
        $mg = new MiniGetopt();
        $mg->addRequired('f', 'format', 'Format to export', 'png|gif|svg')
            ->addOptional('r', 'retry', 'Retry on error', 'count')
            ->addOptional('q', '', 'Quiet mode', 'yes|no')
            ->addNoValue('v', 'verbose', 'Display verbose messages')
            ->addNoValue('', 'version', 'Show version')
        ;

        $expected = 'Export images.'.PHP_EOL
            .PHP_EOL
            .'Usage:'.PHP_EOL
            .'  export -f=png'.PHP_EOL
            .'  export --version'.PHP_EOL
            .PHP_EOL
            .'Options:'.PHP_EOL
            .'  -f --format=<png|gif|svg>  Format to export'.PHP_EOL
            .'  -r --retry=[count]         Retry on error'.PHP_EOL
            .'  -q=[yes|no]                Quiet mode'.PHP_EOL
            .'  -v --verbose               Display verbose messages'.PHP_EOL
            .'     --version               Show version'.PHP_EOL
            .PHP_EOL;

        $this->assertSame($expected, $mg->doc('Export images.', ['export -f=png', 'export --version']));
    }

    #[TestDox('doc() keeps options in insertion order')]
    public function testDocKeepsInsertionOrder(): void
    {
        $mg = new MiniGetopt();
        $mg->addNoValue('z', '', 'Last letter')
            ->addNoValue('a', '', 'First letter')
            ->addNoValue('m', '', 'Middle letter')
        ;

        $expected = 'Options:'.PHP_EOL
            .'  -z  Last letter'.PHP_EOL
            .'  -a  First letter'.PHP_EOL
            .'  -m  Middle letter'.PHP_EOL
            .PHP_EOL;

        $this->assertSame($expected, $mg->doc());
    }

    #[TestDox('doc() aligns descriptions on the longest option')]
    public function testDocAlignment(): void
    {
        $mg = new MiniGetopt();
        $mg->addNoValue('a', '', 'Short')
            ->addRequired('', 'verylongoptionname', 'Long')
        ;

        // "   --verylongoptionname=<value>" is 31 characters long, "-a" is padded to the same length
        $expected = 'Options:'.PHP_EOL
            .'  -a'.str_repeat(' ', 29).'  Short'.PHP_EOL
            .'     --verylongoptionname=<value>  Long'.PHP_EOL
            .PHP_EOL;

        $this->assertSame($expected, $mg->doc());
    }

    #[TestDox('doc() returns the same result when called many times')]
    public function testDocIsIdempotent(): void
    {
        $mg = new MiniGetopt();
        $mg->addRequired('a', 'alpha', 'Alpha');

        $this->assertSame($mg->doc('Desc', ['usage']), $mg->doc('Desc', ['usage']));
    }

    #[TestDox('Options added after doc() are displayed')]
    public function testDocAfterAddingOptions(): void
    {
        $mg = new MiniGetopt();
        $mg->addNoValue('a', '', 'Alpha');
        $before = $mg->doc();
        $mg->addNoValue('b', '', 'Beta');

        $this->assertNotSame($before, $mg->doc());
        $this->assertStringContainsString('  -b  Beta'.PHP_EOL, $mg->doc());
    }
}
