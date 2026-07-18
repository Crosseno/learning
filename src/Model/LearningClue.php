<?php

declare(strict_types=1);

namespace Crosseno\Learning\Model;

use Crosseno\Clues\Model\ClueId;
use Crosseno\Clues\Model\ClueType;
use Crosseno\Lexicon\Identity\StableAnswerKey;

/** Search-safe learning metadata. Clue text remains in the clue provider. */
final readonly class LearningClue
{
    public function __construct(
        public ClueId $clueId,
        public StableAnswerKey $answerKey,
        public LanguagePair $languages,
        public CefrLevel $proficiency,
        public ClueType $type,
        public ?SenseMapping $senseMapping,
        public Confidence $confidence,
        public Ambiguity $ambiguity,
    ) {}
}
