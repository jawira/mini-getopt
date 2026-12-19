<?php declare(strict_types=1);

namespace Jawira\MiniGetopt;

use function ctype_alnum;
use function strlen;

/**
 * Class Validator.
 *
 * @author  Jawira Portugal <dev@tugal.be>
 *
 * @internal
 *
 * @copyright © 2018-2026 Jawira Portugal
 */
class Validator
{
    /**
     * Tells if $shortOption is a valid short option.
     *
     * Options can only have A-Za-z0-9.
     */
    public static function isShortOption(string $shortOption): bool
    {
        $isAlnum = ctype_alnum($shortOption);
        $isOneChar = 1 === strlen($shortOption);

        return $isAlnum && $isOneChar;
    }

    /**
     * Tells if $longOption is a valid long option.
     *
     * Options can only have A-Za-z0-9.
     */
    public static function isLongOption(string $longOption): bool
    {
        $isAlnum = ctype_alnum($longOption);
        $isManyChars = strlen($longOption) > 1;

        return $isAlnum && $isManyChars;
    }

    /**
     * Tells if $string is an empty string.
     */
    public static function isEmptyString(string $string): bool
    {
        return Value::EMPTY_STRING === $string;
    }

    /**
     * Tells if $string is not an empty string.
     */
    public static function isNotEmptyString(string $string): bool
    {
        return !self::isEmptyString($string);
    }

    /**
     * Tells if at least one of method arguments is valid.
     */
    public static function isShortOrLong(string $shortOption, string $longOption): bool
    {
        return self::isShortOption($shortOption) || self::isLongOption($longOption);
    }
}
