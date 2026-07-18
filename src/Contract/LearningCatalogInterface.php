<?php

declare(strict_types=1);

namespace Crosseno\Learning\Contract;

use Crosseno\Learning\Model\CoverageQuery;
use Crosseno\Learning\Model\LearningClue;
use Crosseno\Lexicon\Identity\StableAnswerKey;

interface LearningCatalogInterface
{
    /** @return list<LearningClue> Deterministically ordered metadata; never clue text. */
    public function eligible(CoverageQuery $query, ?StableAnswerKey $answerKey = null): array;

    public function hasApprovedClue(StableAnswerKey $answerKey, CoverageQuery $query): bool;
}
