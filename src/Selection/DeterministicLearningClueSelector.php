<?php

declare(strict_types=1);

namespace Crosseno\Learning\Selection;

use Crosseno\Learning\Contract\LearningCatalogInterface;
use Crosseno\Learning\Model\CoverageQuery;
use Crosseno\Learning\Model\LearningClue;
use Crosseno\Lexicon\Identity\StableAnswerKey;

final readonly class DeterministicLearningClueSelector
{
    public function __construct(private LearningCatalogInterface $catalog) {}

    public function select(StableAnswerKey $answerKey, CoverageQuery $query): ?LearningClue
    {
        return $this->catalog->eligible($query, $answerKey)[0] ?? null;
    }
}
