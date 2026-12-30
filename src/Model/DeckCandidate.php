<?php

declare(strict_types=1);

namespace Crosseno\Learning\Model;

use Crosseno\Clues\Model\ClueId;
use Crosseno\Learning\Exception\InvalidLearningValue;
use Crosseno\Lexicon\Catalog\CatalogWord;

final readonly class DeckCandidate
{
    public function __construct(
        public LanguagePair $languages,
        public ClueId $clueId,
        public CefrLevel $level,
        public string $type,
        public string $prompt,
        public CatalogWord $word,
        public int $difficulty,
    ) {
        if ($type === '' || $prompt === '' || \strlen($prompt) > 8192 || preg_match('//u', $prompt) !== 1
            || $difficulty < 0 || $difficulty > 100) {
            throw new InvalidLearningValue('Invalid deck candidate.');
        }
    }
}
