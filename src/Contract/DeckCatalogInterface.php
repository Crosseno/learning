<?php

declare(strict_types=1);

namespace Crosseno\Learning\Contract;

use Crosseno\Learning\Model\DeckCandidate;
use Crosseno\Learning\Model\DeckQuery;

interface DeckCatalogInterface
{
    /**
     * Select low-ambiguity clues at the exact level and requested mode.
     * Exclude proper names and abbreviations before applying the limit.
     *
     * @return list<DeckCandidate> Ascending clue ID, including repeated answers.
     */
    public function deck(DeckQuery $query): array;
}
