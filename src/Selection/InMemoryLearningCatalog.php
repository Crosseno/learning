<?php

declare(strict_types=1);

namespace Crosseno\Learning\Selection;

use Crosseno\Learning\Contract\LearningCatalogInterface;
use Crosseno\Learning\Exception\InvalidLearningValue;
use Crosseno\Learning\Model\CoverageQuery;
use Crosseno\Learning\Model\LearningClue;
use Crosseno\Lexicon\Identity\StableAnswerKey;

final readonly class InMemoryLearningCatalog implements LearningCatalogInterface
{
    /** @var list<LearningClue> */
    private array $clues;

    /** @param list<LearningClue> $clues */
    public function __construct(array $clues, private LearningClueEligibility $eligibility = new LearningClueEligibility())
    {
        if (!array_is_list($clues)) {
            throw new InvalidLearningValue('Learning clues must be a list.');
        }
        $unique = [];
        foreach ($clues as $clue) {
            if (!$clue instanceof LearningClue || isset($unique[$clue->clueId->value])) {
                throw new InvalidLearningValue('Learning clues must have unique valid clue IDs.');
            }
            $unique[$clue->clueId->value] = $clue;
        }
        $this->clues = array_values($unique);
    }

    public function eligible(CoverageQuery $query, ?StableAnswerKey $answerKey = null): array
    {
        $matches = array_values(array_filter(
            $this->clues,
            fn(LearningClue $clue): bool => ($answerKey === null || $clue->answerKey->coreKey->value === $answerKey->coreKey->value)
                && $this->eligibility->allows($clue, $query),
        ));
        usort($matches, self::compare(...));

        return \array_slice($matches, 0, $query->maximumResults);
    }

    public function hasApprovedClue(StableAnswerKey $answerKey, CoverageQuery $query): bool
    {
        return $this->eligible($query, $answerKey) !== [];
    }

    private static function compare(LearningClue $left, LearningClue $right): int
    {
        return $right->confidence->basisPoints <=> $left->confidence->basisPoints
            ?: $left->ambiguity->basisPoints <=> $right->ambiguity->basisPoints
            ?: ($right->senseMapping?->equivalence->strength() ?? 0) <=> ($left->senseMapping?->equivalence->strength() ?? 0)
            ?: strcmp($left->clueId->value, $right->clueId->value);
    }
}
