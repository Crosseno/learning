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

    /** @var array<string, list<LearningClue>> */
    private array $cluesByAnswerKey;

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
        $sorted = array_values($unique);
        usort($sorted, self::compare(...));
        $byAnswerKey = [];
        foreach ($sorted as $clue) {
            $byAnswerKey[$clue->answerKey->coreKey->value][] = $clue;
        }
        $this->clues = $sorted;
        $this->cluesByAnswerKey = $byAnswerKey;
    }

    public function eligible(CoverageQuery $query, ?StableAnswerKey $answerKey = null): array
    {
        $source = $answerKey === null
            ? $this->clues
            : ($this->cluesByAnswerKey[$answerKey->coreKey->value] ?? []);

        $matches = [];
        foreach ($source as $clue) {
            if ($this->eligibility->allows($clue, $query)) {
                $matches[] = $clue;
                if (\count($matches) === $query->maximumResults) {
                    break;
                }
            }
        }

        return $matches;
    }

    public function hasApprovedClue(StableAnswerKey $answerKey, CoverageQuery $query): bool
    {
        foreach ($this->cluesByAnswerKey[$answerKey->coreKey->value] ?? [] as $clue) {
            if ($this->eligibility->allows($clue, $query)) {
                return true;
            }
        }

        return false;
    }

    private static function compare(LearningClue $left, LearningClue $right): int
    {
        return $right->confidence->basisPoints <=> $left->confidence->basisPoints
            ?: $left->ambiguity->basisPoints <=> $right->ambiguity->basisPoints
            ?: ($right->senseMapping?->equivalence->strength() ?? 0) <=> ($left->senseMapping?->equivalence->strength() ?? 0)
            ?: strcmp($left->clueId->value, $right->clueId->value);
    }
}
