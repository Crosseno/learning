<?php

declare(strict_types=1);

namespace Crosseno\Learning\Selection;

use Crosseno\Learning\Model\CoverageQuery;
use Crosseno\Learning\Model\LearningClue;

final readonly class LearningClueEligibility
{
    public function allows(LearningClue $clue, CoverageQuery $query): bool
    {
        return $clue->languages->equals($query->languages)
            && $clue->proficiency->isAtOrBelow($query->maximumProficiency)
            && $query->includesType($clue->type)
            && $clue->senseMapping?->isEligible() === true
            && $clue->confidence->meets($query->minimumConfidence)
            && $clue->ambiguity->isAtMost($query->maximumAmbiguity)
            && !$query->wasRecentlyUsed($clue->clueId)
            && !$query->excludes($clue->answerKey);
    }
}
