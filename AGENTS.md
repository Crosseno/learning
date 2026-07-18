# Repository guidance

- Keep learning contracts storage-neutral and directional; never infer a reverse mapping.
- Filter metadata before generation and do not load clue text in coverage searches.
- Reject coverage masks whose answer-pack digest, tokenization profile, or ordinal-space ID differs.
- Treat CEFR as a documented proficiency rubric, never as a frequency proxy.
- Preserve deterministic ordering with clue ID as the final tie-break.
- Run `composer check` before handoff.
