<?php

declare(strict_types=1);

namespace Crosseno\Learning\Model;

use Crosseno\Learning\Exception\InvalidLearningValue;

final readonly class Ambiguity
{
    public const MAXIMUM = 10_000;

    public function __construct(public int $basisPoints)
    {
        if ($basisPoints < 0 || $basisPoints > self::MAXIMUM) {
            throw new InvalidLearningValue('Ambiguity must be between 0 and 10,000 basis points.');
        }
    }

    public function isAtMost(self $maximum): bool
    {
        return $this->basisPoints <= $maximum->basisPoints;
    }
}
