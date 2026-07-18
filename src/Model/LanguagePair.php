<?php

declare(strict_types=1);

namespace Crosseno\Learning\Model;

use Crosseno\Learning\Exception\InvalidLearningValue;
use Crosseno\Lexicon\Language\LanguageCode;

final readonly class LanguagePair implements \Stringable
{
    public function __construct(
        public LanguageCode $answerLanguage,
        public LanguageCode $clueLanguage,
    ) {
        if ($answerLanguage->value === $clueLanguage->value) {
            throw new InvalidLearningValue('A bilingual language pair requires different answer and clue languages.');
        }
    }

    public function equals(self $other): bool
    {
        return $this->answerLanguage->value === $other->answerLanguage->value
            && $this->clueLanguage->value === $other->clueLanguage->value;
    }

    public function reverse(): self
    {
        return new self($this->clueLanguage, $this->answerLanguage);
    }

    public function __toString(): string
    {
        return $this->answerLanguage->value . '>' . $this->clueLanguage->value;
    }
}
