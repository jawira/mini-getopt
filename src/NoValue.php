<?php declare(strict_types=1);

namespace Jawira\MiniGetopt;

use Override;

/**
 * @internal
 *
 * @author  Jawira Portugal <dev@tugal.be>
 * @copyright © 2018-2026 Jawira Portugal
 */
class NoValue extends Value
{
    public function __construct(
        string $shortOption = self::EMPTY_STRING,
        string $longOption = self::EMPTY_STRING,
        string $description = self::EMPTY_STRING
    ) {
        parent::__construct($shortOption, $longOption, $description, self::EMPTY_STRING);
    }

    #[Override]
    protected function getSeparator(): string
    {
        return '';
    }

    #[Override]
    protected function getDocTemplate(): string
    {
        return '%s%s';
    }
}
