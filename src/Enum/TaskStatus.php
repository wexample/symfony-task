<?php

namespace Wexample\SymfonyTask\Enum;

/**
 * Whether a task still asks for something.
 */
enum TaskStatus: string
{
    case Open = 'open';

    /** Nothing left of it: kept to be read again. */
    case Done = 'done';

    /**
     * The status a word stands for, wherever it comes from. One nobody knows
     * reads as open: work left is never hidden behind a word misspelt.
     */
    public static function fromWord(?string $word): self
    {
        return self::tryFrom((string) $word) ?? self::Open;
    }
}
