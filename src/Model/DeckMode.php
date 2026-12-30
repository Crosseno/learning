<?php

declare(strict_types=1);

namespace Crosseno\Learning\Model;

enum DeckMode: string
{
    case Mixed = 'mixed';
    case Contextual = 'contextual';
    case Synonym = 'synonym';
    case Definition = 'definition';
}
