<?php

declare(strict_types=1);

namespace Crosseno\Learning\Tests\Integration;

use Crosseno\Learning\Coverage\CoverageCompatibility;
use Crosseno\Learning\Exception\InvalidLearningValue;
use Crosseno\Learning\Manifest\LearningPackManifest;
use Crosseno\Learning\Model\CefrLevel;
use Crosseno\Learning\Model\DeckQuery;
use Crosseno\Learning\Model\LanguagePair;
use Crosseno\Lexicon\Language\LanguageCode;
use Crosseno\Lexicon\Manifest\ArtifactMetadata;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DeckContractTest extends TestCase
{
    /** @return iterable<string,array{string}> */
    public static function invalidArtifacts(): iterable
    {
        yield 'missing' => ['missing'];
        yield 'numeric object' => ['object'];
    }

    #[DataProvider('invalidArtifacts')]
    public function testManifestBindsBothArtifacts(string $case): void
    {
        $manifest = new LearningPackManifest(
            'pack',
            '1',
            new LanguagePair(new LanguageCode('en'), new LanguageCode('pl')),
            'rubric',
            '0.1.0',
            '0.1.0',
            '0.1.0',
            '0.1.0',
            10,
            new CoverageCompatibility(str_repeat('b', 64), 'letters', 'space'),
            [new ArtifactMetadata('learning.sqlite', 1000, str_repeat('1', 64)), new ArtifactMetadata('coverage.json', 200, str_repeat('0', 64))],
        );
        self::assertSame($manifest->toJson(), LearningPackManifest::fromJson($manifest->toJson())->toJson());
        self::assertSame(2, $manifest->jsonSerialize()['version']);
        $data = $manifest->jsonSerialize();
        if ($case === 'missing') {
            unset($data['artifacts']);
        } else {
            $data['artifacts'] = (object) $manifest->artifacts;
        }
        $this->expectException(InvalidLearningValue::class);
        LearningPackManifest::fromJson(json_encode($data, JSON_THROW_ON_ERROR));
    }

    public function testDeckLimitIsBounded(): void
    {
        self::assertSame(500, (new DeckQuery(CefrLevel::B2))->limit);
        $this->expectException(InvalidLearningValue::class);
        new DeckQuery(CefrLevel::A1, limit: 501);
    }
}
