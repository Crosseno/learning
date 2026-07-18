<?php

declare(strict_types=1);

namespace Crosseno\Learning\Manifest;

use Crosseno\Learning\Coverage\CoverageCompatibility;
use Crosseno\Learning\Exception\InvalidLearningValue;
use Crosseno\Learning\Model\LanguagePair;
use Crosseno\Lexicon\Exception\InvalidLexiconValue;
use Crosseno\Lexicon\Language\LanguageCode;
use Crosseno\Lexicon\Serialization\DuplicateJsonKeyGuard;

final readonly class LearningPackManifest implements \JsonSerializable
{
    public const SCHEMA = 'crosseno-learning-pack-manifest';
    public const VERSION = 1;

    public function __construct(
        public string $packId,
        public string $dataVersion,
        public LanguagePair $languages,
        public string $cefrRubric,
        public string $minimumCoreVersion,
        public string $minimumLexiconVersion,
        public string $minimumCluesVersion,
        public string $minimumLearningVersion,
        public int $recordCount,
        public CoverageCompatibility $answerPack,
    ) {
        foreach (['pack ID' => $packId, 'data version' => $dataVersion] as $label => $value) {
            if (preg_match('/^[A-Za-z0-9][A-Za-z0-9._+-]{0,127}$/D', $value) !== 1) {
                throw new InvalidLearningValue(ucfirst($label) . ' must be a portable identifier.');
            }
        }
        foreach ([$minimumCoreVersion, $minimumLexiconVersion, $minimumCluesVersion, $minimumLearningVersion] as $version) {
            if (preg_match('/^(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)(?:-[0-9A-Za-z.-]+)?(?:\+[0-9A-Za-z.-]+)?$/D', $version) !== 1) {
                throw new InvalidLearningValue('Learning-pack compatibility versions must be semantic versions.');
            }
        }
        if ($cefrRubric === '' || \strlen($cefrRubric) > 8_192 || preg_match('//u', $cefrRubric) !== 1) {
            throw new InvalidLearningValue('A learning pack must document its CEFR rubric in valid UTF-8.');
        }
        if ($recordCount < 0) {
            throw new InvalidLearningValue('Learning-pack record count cannot be negative.');
        }
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): array
    {
        return [
            'schema' => self::SCHEMA,
            'version' => self::VERSION,
            'packId' => $this->packId,
            'dataVersion' => $this->dataVersion,
            'direction' => [
                'answerLanguage' => $this->languages->answerLanguage->value,
                'clueLanguage' => $this->languages->clueLanguage->value,
            ],
            'cefrRubric' => $this->cefrRubric,
            'compatibility' => [
                'minimumCoreVersion' => $this->minimumCoreVersion,
                'minimumLexiconVersion' => $this->minimumLexiconVersion,
                'minimumCluesVersion' => $this->minimumCluesVersion,
                'minimumLearningVersion' => $this->minimumLearningVersion,
            ],
            'recordCount' => $this->recordCount,
            'answerPack' => [
                'stableKeyDigest' => $this->answerPack->answerPackStableKeyDigest,
                'tokenizationProfileId' => $this->answerPack->tokenizationProfileId,
                'ordinalSpaceId' => $this->answerPack->ordinalSpaceId,
            ],
        ];
    }

    public function toJson(): string
    {
        return json_encode($this, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    public static function fromJson(string $json, int $maximumBytes = 65_536): self
    {
        if ($maximumBytes < 1 || \strlen($json) > $maximumBytes) {
            throw new InvalidLearningValue('Learning-pack manifest exceeds its byte limit.');
        }
        try {
            DuplicateJsonKeyGuard::assertNone($json);
            $data = self::object(
                json_decode($json, true, 32, JSON_THROW_ON_ERROR),
                ['schema', 'version', 'packId', 'dataVersion', 'direction', 'cefrRubric', 'compatibility', 'recordCount', 'answerPack'],
            );
            if (($data['schema'] ?? null) !== self::SCHEMA || ($data['version'] ?? null) !== self::VERSION) {
                throw new InvalidLearningValue('Learning-pack manifest schema or version is unsupported.');
            }
            $direction = self::object($data['direction'] ?? null, ['answerLanguage', 'clueLanguage']);
            $compatibility = self::object($data['compatibility'] ?? null, ['minimumCoreVersion', 'minimumLexiconVersion', 'minimumCluesVersion', 'minimumLearningVersion']);
            $answerPack = self::object($data['answerPack'] ?? null, ['stableKeyDigest', 'tokenizationProfileId', 'ordinalSpaceId']);

            return new self(
                self::string($data, 'packId'),
                self::string($data, 'dataVersion'),
                new LanguagePair(new LanguageCode(self::string($direction, 'answerLanguage')), new LanguageCode(self::string($direction, 'clueLanguage'))),
                self::string($data, 'cefrRubric'),
                self::string($compatibility, 'minimumCoreVersion'),
                self::string($compatibility, 'minimumLexiconVersion'),
                self::string($compatibility, 'minimumCluesVersion'),
                self::string($compatibility, 'minimumLearningVersion'),
                self::integer($data, 'recordCount'),
                new CoverageCompatibility(
                    self::string($answerPack, 'stableKeyDigest'),
                    self::string($answerPack, 'tokenizationProfileId'),
                    self::string($answerPack, 'ordinalSpaceId'),
                ),
            );
        } catch (InvalidLexiconValue|\JsonException|\TypeError|\ValueError $exception) {
            throw new InvalidLearningValue('Learning-pack manifest contains invalid JSON data.', previous: $exception);
        }
    }

    /**
     * @param array<string, mixed> $data
     * @param list<string> $keys
     */
    private static function exactKeys(array $data, array $keys): void
    {
        $actual = array_keys($data);
        sort($actual, SORT_STRING);
        sort($keys, SORT_STRING);
        if ($actual !== $keys) {
            throw new InvalidLearningValue('Learning-pack manifest contains missing or unknown fields.');
        }
    }

    /**
     * @param list<string> $keys
     * @return array<string, mixed>
     */
    private static function object(mixed $value, array $keys): array
    {
        if (!\is_array($value) || array_is_list($value)) {
            throw new InvalidLearningValue('Learning-pack manifest field must be an object.');
        }
        $result = [];
        foreach ($value as $key => $item) {
            if (!\is_string($key)) {
                throw new InvalidLearningValue('Learning-pack manifest object keys must be strings.');
            }
            $result[$key] = $item;
        }
        self::exactKeys($result, $keys);

        return $result;
    }

    /** @param array<string, mixed> $data */
    private static function string(array $data, string $key): string
    {
        if (!isset($data[$key]) || !\is_string($data[$key])) {
            throw new InvalidLearningValue('Learning-pack manifest string field is invalid.');
        }

        return $data[$key];
    }

    /** @param array<string, mixed> $data */
    private static function integer(array $data, string $key): int
    {
        if (!isset($data[$key]) || !\is_int($data[$key])) {
            throw new InvalidLearningValue('Learning-pack manifest integer field is invalid.');
        }

        return $data[$key];
    }
}
