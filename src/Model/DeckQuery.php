<?php

declare(strict_types=1);

namespace Crosseno\Learning\Model;

use Crosseno\Learning\Exception\InvalidLearningValue;

/** One proficiency level, distinct from CoverageQuery's proficiency ceiling. */
final readonly class DeckQuery
{
    public function __construct(
        public CefrLevel $level,
        public DeckMode $mode = DeckMode::Mixed,
        public int $limit = 500,
    ) {
        if ($limit < 1 || $limit > 500) {
            throw new InvalidLearningValue('A deck query accepts 1–500 candidates.');
        }
    }
}
