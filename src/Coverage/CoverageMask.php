<?php

declare(strict_types=1);

namespace Crosseno\Learning\Coverage;

use Crosseno\Learning\Exception\IncompatibleCoverageMask;
use Crosseno\Learning\Exception\InvalidLearningValue;
use Crosseno\Lexicon\Manifest\LanguagePackManifest;

final readonly class CoverageMask
{
    /** @var array<int, true> */
    private array $covered;

    /** @param list<int> $ordinals */
    public function __construct(
        public CoverageCompatibility $compatibility,
        public int $ordinalCount,
        array $ordinals,
    ) {
        if ($ordinalCount < 0 || !array_is_list($ordinals)) {
            throw new InvalidLearningValue('Coverage mask ordinal data is invalid.');
        }
        $covered = [];
        foreach ($ordinals as $ordinal) {
            if (!\is_int($ordinal) || $ordinal < 0 || $ordinal >= $ordinalCount) {
                throw new InvalidLearningValue('Coverage mask contains an out-of-range ordinal.');
            }
            $covered[$ordinal] = true;
        }
        $this->covered = $covered;
    }

    public function assertCompatible(LanguagePackManifest $answerPack): void
    {
        if (!$this->compatibility->matches($answerPack) || $this->ordinalCount !== $answerPack->recordCount) {
            throw new IncompatibleCoverageMask('Coverage mask does not match the declared answer-pack ordinal space.');
        }
    }

    public function contains(int $ordinal): bool
    {
        if ($ordinal < 0 || $ordinal >= $this->ordinalCount) {
            throw new InvalidLearningValue('Coverage ordinal is out of range.');
        }

        return isset($this->covered[$ordinal]);
    }

    /** @return list<int> */
    public function ordinals(): array
    {
        $ordinals = array_keys($this->covered);
        sort($ordinals, SORT_NUMERIC);

        return $ordinals;
    }
}
