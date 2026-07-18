<?php

declare(strict_types=1);

namespace Crosseno\Learning\Coverage;

use Crosseno\Learning\Exception\InvalidLearningValue;
use Crosseno\Lexicon\Manifest\LanguagePackManifest;

final readonly class CoverageCompatibility
{
    public function __construct(
        public string $answerPackStableKeyDigest,
        public string $tokenizationProfileId,
        public string $ordinalSpaceId,
    ) {
        if (preg_match('/^[a-f0-9]{64}$/D', $answerPackStableKeyDigest) !== 1) {
            throw new InvalidLearningValue('Answer-pack stable-key digest must be lowercase SHA-256 hexadecimal.');
        }
        foreach (['tokenization profile ID' => $tokenizationProfileId, 'ordinal-space ID' => $ordinalSpaceId] as $label => $value) {
            if (preg_match('/^[A-Za-z0-9][A-Za-z0-9._+-]{0,127}$/D', $value) !== 1) {
                throw new InvalidLearningValue(ucfirst($label) . ' must be a portable identifier.');
            }
        }
    }

    public static function fromAnswerPack(LanguagePackManifest $manifest): self
    {
        return new self(
            $manifest->stableKeyDigest,
            $manifest->metadata->tokenizationProfileId,
            $manifest->ordinalSpaceId,
        );
    }

    public function matches(LanguagePackManifest $manifest): bool
    {
        return hash_equals($this->answerPackStableKeyDigest, $manifest->stableKeyDigest)
            && $this->tokenizationProfileId === $manifest->metadata->tokenizationProfileId
            && $this->ordinalSpaceId === $manifest->ordinalSpaceId;
    }
}
