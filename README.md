# crosseno/learning

Storage-neutral contracts for directional bilingual learning packs in Crosseno.

The package models CEFR proficiency, approved sense mappings, confidence and ambiguity thresholds, metadata-only eligibility queries, deterministic selection, and coverage masks tied to a specific answer-pack ordinal space.

```bash
composer install
composer check
```

The library contains no language dataset and no clue text storage. A concrete learning pack supplies a catalog and documents its CEFR rubric in its manifest.

The typical runtime flow is metadata-only and directional:

```php
use Crosseno\Learning\Model\CoverageQuery;

$manifest = $learningPack->manifest();
$query = new CoverageQuery(
    $manifest->languages,
    $proficiency,
    maximumResults: 10_000,
);
$mask = $learningPack->coverageIndex()->query($query);
$mask->assertCompatible($answerPack->manifest());
$eligibleClues = $learningPack->catalog()->eligible($query);
```

The host supplies `$learningPack`, `$answerPack`, and the learner's
`$proficiency`. The coverage query never loads clue text into generator search.

## Exact-level decks and manifest v2

`Contract\DeckCatalogInterface::deck` returns a bounded window of prompts with eligible answer cells and display text. Use `new DeckQuery(CefrLevel::B1, DeckMode::Contextual, 500)` for a single level. Mode, low ambiguity and answer eligibility apply before the first 500 clues in ID order. Leave seeded deduplication to the game. Existing `CoverageQuery` callers retain ceiling semantics and metadata-only access.

Version 2 of `LearningPackManifest` adds the byte length and SHA-256 digest of `learning.sqlite` and `coverage.json`. The answer-set digest and ordinal-space identity remain separate. Version 1 is readable as legacy metadata with an empty artifact list. The runtime adapter `crosseno/learning-sqlite` requires v2. Rebuild the manifest from trusted publisher artifacts before loading an older pack.
