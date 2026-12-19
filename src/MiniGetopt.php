<?php declare(strict_types=1);

namespace Jawira\MiniGetopt;

use Throwable;

use function array_key_exists;
use function array_map;
use function array_reduce;
use function getopt;
use function implode;
use function is_array;
use function max;
use function mb_strlen;
use function str_pad;

use const PHP_EOL;

/**
 * Very simple `getopt()` wrapper.
 *
 * @see     https://www.php.net/manual/en/function.getopt.php
 *
 * @author  Jawira Portugal <dev@tugal.be>
 * @copyright © 2018-2026 Jawira Portugal
 */
class MiniGetopt
{
    /** @var Value[] */
    protected array $options = Value::EMPTY_ARRAY;

    /**
     * Create an option with required value.
     *
     * @return $this
     *
     * @throws MiniGetoptException
     */
    public function addRequired(
        string $shortOption = Value::EMPTY_STRING,
        string $longOption = Value::EMPTY_STRING,
        string $description = Value::EMPTY_STRING,
        string $placeholder = Value::PLACEHOLDER
    ): self {
        $this->options[] = new RequiredValue($shortOption, $longOption, $description, $placeholder);

        return $this;
    }

    /**
     * Create an option with optional value.
     *
     * @throws MiniGetoptException
     */
    public function addOptional(
        string $shortOption = Value::EMPTY_STRING,
        string $longOption = Value::EMPTY_STRING,
        string $description = Value::EMPTY_STRING,
        string $placeholder = Value::PLACEHOLDER
    ): self {
        $this->options[] = new OptionalValue($shortOption, $longOption, $description, $placeholder);

        return $this;
    }

    /**
     * Create an option without value.
     *
     * @return $this
     *
     * @throws MiniGetoptException
     */
    public function addNoValue(
        string $shortOption = Value::EMPTY_STRING,
        string $longOption = Value::EMPTY_STRING,
        string $description = Value::EMPTY_STRING
    ): self {
        $this->options[] = new NoValue($shortOption, $longOption, $description);

        return $this;
    }

    /**
     * Calls `getopt()` function.
     *
     * @param null|int $optind the index where argument parsing stopped will be written to this variable
     *
     * @return array<string, false|list<false|string>|string>
     *
     * @throws MiniGetoptException
     * @throws Throwable
     */
    public function getopt(?int &$optind = null): array
    {
        $shortOptions = Value::EMPTY_STRING;
        $longOptions = Value::EMPTY_ARRAY;

        foreach ($this->options as $option) {
            $shortOptions .= $option->getShortOption();
            $long = $option->getLongOption();
            if (Value::EMPTY_STRING !== $long) {
                $longOptions[] = $long;
            }
        }

        $getopt = getopt($shortOptions, $longOptions, $optind);
        if (!is_array($getopt)) {
            throw new MiniGetoptException('Failure when running getopt function');
        }

        /** @var array<string, false|list<false|string>|string> $getopt */
        return $getopt;
    }

    /**
     * Generate cli documentation.
     *
     * @noinspection PhpUnused
     *
     * @see          http://docopt.org/
     *
     * @param string[] $usages
     */
    public function doc(string $description = '', array $usages = []): string
    {
        $doc = $description ? $description.PHP_EOL.PHP_EOL : '';
        $doc .= $this->assembleUsage($usages);
        $doc .= $this->assembleOptions($this->options);

        return $doc;
    }

    /**
     * Get the value of a single option.
     *
     * This function returns:
     *
     * - `string` when a value is given
     * - `false` when no value is given
     * - a list when the option is repeated
     * - `null` when it is absent
     *
     * @return null|false|list<false|string>|string
     *
     * @throws MiniGetoptException
     * @throws Throwable
     */
    public function getOption(string $shortOption, string $longOption): array|false|string|null
    {
        if (!Validator::isShortOrLong($shortOption, $longOption)) {
            throw new MiniGetoptException('You should define at least short option or long option');
        }
        $getopt = $this->getopt();
        if (array_key_exists($shortOption, $getopt)) {
            return $getopt[$shortOption];
        }
        if (array_key_exists($longOption, $getopt)) {
            return $getopt[$longOption];
        }

        return null;
    }

    /**
     * @param string[] $usages
     */
    protected function assembleUsage(array $usages): string
    {
        if (empty($usages)) {
            return '';
        }

        $prepend = function (string $text): string {
            return "  {$text}";
        };

        $usages = array_map($prepend, $usages);

        return 'Usage:'.PHP_EOL.implode(PHP_EOL, $usages).PHP_EOL.PHP_EOL;
    }

    /**
     * @param Value[] $options
     */
    protected function assembleOptions(array $options): string
    {
        if (empty($options)) {
            return '';
        }

        $section = 'Options:'.PHP_EOL;
        $findMax = function (int $carry, Value $value): int {
            return max(mb_strlen($value->getDocNames()), $carry);
        };
        $padding = array_reduce($options, $findMax, 0);

        foreach ($options as $option) {
            $section .= '  '.str_pad($option->getDocNames(), $padding).'  '.$option->getDescription().PHP_EOL;
        }

        return $section.PHP_EOL;
    }
}
