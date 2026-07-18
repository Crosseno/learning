<?php

declare(strict_types=1);

namespace Crosseno\Learning\Model;

enum TranslationEquivalence: string
{
    case Exact = 'exact';
    case Contextual = 'contextual';
    case Partial = 'partial';
    case None = 'none';

    public function strength(): int
    {
        return match ($this) {
            self::Exact => 3,
            self::Contextual => 2,
            self::Partial => 1,
            self::None => 0,
        };
    }
}
