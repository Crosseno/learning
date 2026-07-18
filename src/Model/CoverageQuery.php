<?php

declare(strict_types=1);

namespace Crosseno\Learning\Model;

use Crosseno\Clues\Model\ClueId;
use Crosseno\Clues\Model\ClueType;
use Crosseno\Learning\Exception\InvalidLearningValue;
use Crosseno\Lexicon\Identity\StableAnswerKey;

final readonly class CoverageQuery
{
    /** @var list<ClueType> */
    private array $types;

    /** @var array<string, true> */
    private array $recentClueIds;

    /** @var array<string, true> */
    private array $excludedAnswerKeys;

    /**
     * @param list<ClueType> $types Empty means every clue type.
     * @param list<ClueId> $recentClueIds Clues excluded by the caller's recent-usage window.
     * @param list<StableAnswerKey> $excludedAnswerKeys
     */
    public function __construct(
        public LanguagePair $languages,
        public CefrLevel $maximumProficiency,
        array $types = [],
        public Confidence $minimumConfidence = new Confidence(0),
        public Ambiguity $maximumAmbiguity = new Ambiguity(Ambiguity::MAXIMUM),
        array $recentClueIds = [],
        array $excludedAnswerKeys = [],
        public int $maximumResults = 10_000,
    ) {
        if (!array_is_list($types) || !array_is_list($recentClueIds) || !array_is_list($excludedAnswerKeys)
            || $maximumResults < 1 || $maximumResults > 1_000_000) {
            throw new InvalidLearningValue('Coverage query lists or result limit are invalid.');
        }

        $typeMap = [];
        foreach ($types as $type) {
            if (!$type instanceof ClueType) {
                throw new InvalidLearningValue('Every coverage clue type must be a ClueType.');
            }
            $typeMap[$type->value] = $type;
        }
        ksort($typeMap, SORT_STRING);
        $this->types = array_values($typeMap);

        $this->recentClueIds = self::clueIdSet($recentClueIds);
        $this->excludedAnswerKeys = self::answerKeySet($excludedAnswerKeys);
    }

    /** @return list<ClueType> */
    public function types(): array
    {
        return $this->types;
    }

    public function includesType(ClueType $type): bool
    {
        return $this->types === [] || \in_array($type, $this->types, true);
    }

    public function wasRecentlyUsed(ClueId $id): bool
    {
        return isset($this->recentClueIds[$id->value]);
    }

    public function excludes(StableAnswerKey $key): bool
    {
        return isset($this->excludedAnswerKeys[$key->coreKey->value]);
    }

    /**
     * @param list<object> $values
     * @return array<string, true>
     */
    private static function clueIdSet(array $values): array
    {
        $result = [];
        foreach ($values as $value) {
            if (!$value instanceof ClueId) {
                throw new InvalidLearningValue('Recent clue values have an invalid type.');
            }
            $result[$value->value] = true;
        }

        return $result;
    }

    /**
     * @param list<object> $values
     * @return array<string, true>
     */
    private static function answerKeySet(array $values): array
    {
        $result = [];
        foreach ($values as $value) {
            if (!$value instanceof StableAnswerKey) {
                throw new InvalidLearningValue('Excluded answer values have an invalid type.');
            }
            $result[$value->coreKey->value] = true;
        }

        return $result;
    }
}
