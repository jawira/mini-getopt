<?php declare(strict_types=1);

namespace Jawira\MiniGetopt;

use Override;

/**
 * @internal
 *
 * @author  Jawira Portugal <dev@tugal.be>
 * @copyright © 2018-2026 Jawira Portugal
 */
class OptionalValue extends Value
{
    #[Override]
    protected function getSeparator(): string
    {
        return '::';
    }

    #[Override]
    protected function getDocTemplate(): string
    {
        return '%s=[%s]';
    }
}
