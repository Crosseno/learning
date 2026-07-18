# Learning package architecture

`crosseno/learning` defines storage-neutral, directional learning-pack
contracts. A `LearningPackInterface` exposes a manifest, a metadata catalog,
and a coverage index; it does not own clue text storage or persistence.

`LearningCatalogInterface` applies language direction, CEFR, confidence,
ambiguity, sense-mapping, and history filters before generation. A coverage
index converts the eligible answer keys into an ordinal mask. Every mask carries
the answer-pack stable-key digest, tokenization profile, and ordinal-space ID,
and consumers must verify that tuple before using its ordinals.

The in-memory catalog and coverage index are deterministic reference adapters.
Production datasets may use other storage implementations while preserving the
same ordering, limits, and compatibility checks. Reverse-language coverage is
never inferred from a forward pack.
