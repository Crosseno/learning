<?php

declare(strict_types=1);

namespace Crosseno\Learning\Coverage;

use Crosseno\Learning\Contract\CoverageIndexInterface;
use Crosseno\Learning\Contract\LearningCatalogInterface;
use Crosseno\Learning\Exception\InvalidLearningValue;
use Crosseno\Learning\Model\CoverageQuery;
use Crosseno\Lexicon\Identity\StableAnswerKey;

final readonly class InMemoryCoverageIndex implements CoverageIndexInterface
{
    /** @var list<StableAnswerKey> */
    private array $answersByOrdinal;

    /** @param list<StableAnswerKey> $answersByOrdinal */
    public function __construct(
        private CoverageCompatibility $compatibility,
        private LearningCatalogInterface $catalog,
        array $answersByOrdinal,
    ) {
        if (!array_is_list($answersByOrdinal)) {
            throw new InvalidLearningValue('Answer ordinals must be a list.');
        }
        $seen = [];
        foreach ($answersByOrdinal as $answer) {
            if (!$answer instanceof StableAnswerKey || isset($seen[$answer->coreKey->value])) {
                throw new InvalidLearningValue('Answer ordinals must contain unique stable answer keys.');
            }
            $seen[$answer->coreKey->value] = true;
        }
        $this->answersByOrdinal = $answersByOrdinal;
    }

    public function query(CoverageQuery $query): CoverageMask
    {
        $ordinals = [];
        foreach ($this->answersByOrdinal as $ordinal => $answer) {
            if ($this->catalog->hasApprovedClue($answer, $query)) {
                $ordinals[] = $ordinal;
            }
        }

        return new CoverageMask($this->compatibility, \count($this->answersByOrdinal), $ordinals);
    }
}
