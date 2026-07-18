<?php

declare(strict_types=1);

namespace Crosseno\Learning\Model;

use Crosseno\Lexicon\Identity\StableSenseKey;

final readonly class SenseMapping
{
    public function __construct(
        public StableSenseKey $answerSense,
        public StableSenseKey $clueSense,
        public TranslationEquivalence $equivalence,
        public bool $approved,
    ) {}

    public function isEligible(): bool
    {
        return $this->approved && $this->equivalence !== TranslationEquivalence::None;
    }
}
