<?php

declare(strict_types=1);

namespace Crosseno\Learning\Tests\Integration;

use Crosseno\Learning\Coverage\CoverageCompatibility;
use Crosseno\Learning\Coverage\InMemoryCoverageIndex;
use Crosseno\Learning\Exception\IncompatibleCoverageMask;
use Crosseno\Learning\Manifest\LearningPackManifest;
use Crosseno\Learning\Model\CefrLevel;
use Crosseno\Learning\Model\CoverageQuery;
use Crosseno\Learning\Selection\DeterministicLearningClueSelector;
use Crosseno\Learning\Selection\InMemoryLearningCatalog;
use Crosseno\Learning\Tests\Support\Fixtures;
use Crosseno\Lexicon\Identity\StableKeyAlgorithmVersion;
use Crosseno\Lexicon\Language\LanguageCode;
use Crosseno\Lexicon\Manifest\LanguagePackManifest;
use Crosseno\Lexicon\Manifest\LanguagePackMetadata;
use PHPUnit\Framework\TestCase;

final class CoverageAndSelectionTest extends TestCase
{
    private const DIGEST = 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa';

    public function testCoverageAndSelectionAreDeterministic(): void
    {
        $cat = Fixtures::answer('cat');
        $dog = Fixtures::answer('dog');
        $catalog = new InMemoryLearningCatalog([
            Fixtures::clue('z-last', $cat, confidence: 9_000, ambiguity: 100),
            Fixtures::clue('a-first', $cat, confidence: 9_000, ambiguity: 100),
        ]);
        $compatibility = new CoverageCompatibility(self::DIGEST, 'cells-v1', 'answers-v1');
        $mask = (new InMemoryCoverageIndex($compatibility, $catalog, [$cat, $dog]))
            ->query(new CoverageQuery(Fixtures::pair(), CefrLevel::C2));

        self::assertSame([0], $mask->ordinals());
        self::assertTrue($mask->contains(0));
        self::assertFalse($mask->contains(1));
        self::assertSame('a-first', (new DeterministicLearningClueSelector($catalog))
            ->select($cat, new CoverageQuery(Fixtures::pair(), CefrLevel::C2))?->clueId->value);
    }

    public function testStaleCoverageMaskIsRejectedInsteadOfRemapped(): void
    {
        $answer = Fixtures::answer('cat');
        $catalog = new InMemoryLearningCatalog([Fixtures::clue('cat', $answer)]);
        $mask = (new InMemoryCoverageIndex(
            new CoverageCompatibility(self::DIGEST, 'cells-v1', 'answers-v1'),
            $catalog,
            [$answer],
        ))->query(new CoverageQuery(Fixtures::pair(), CefrLevel::A1));

        $mask->assertCompatible($this->answerManifest(self::DIGEST, 'cells-v1', 'answers-v1'));
        $this->expectException(IncompatibleCoverageMask::class);
        $mask->assertCompatible($this->answerManifest(str_repeat('b', 64), 'cells-v1', 'answers-v1'));
    }

    public function testLearningManifestDocumentsDirectionAndCefrRubric(): void
    {
        $manifest = new LearningPackManifest(
            'en-pl',
            '2026.1',
            Fixtures::pair(),
            'Levels are assigned from reviewed communicative competencies; frequency is only supporting evidence.',
            '0.1.0',
            '0.1.0',
            '0.1.0',
            '0.1.0',
            1,
            new CoverageCompatibility(self::DIGEST, 'cells-v1', 'answers-v1'),
        );
        $decoded = LearningPackManifest::fromJson($manifest->toJson());

        self::assertTrue($decoded->languages->equals(Fixtures::pair()));
        self::assertSame($manifest->cefrRubric, $decoded->cefrRubric);
        self::assertSame($manifest->toJson(), $decoded->toJson());
    }

    private function answerManifest(string $digest, string $profile, string $ordinals): LanguagePackManifest
    {
        return new LanguagePackManifest(
            new LanguagePackMetadata(
                'answers-en',
                new LanguageCode('en'),
                '2026.1',
                'normal-v1',
                $profile,
                StableKeyAlgorithmVersion::v1(),
            ),
            '0.1.0',
            '0.1.0',
            '0.1.0',
            [],
            1,
            0,
            [],
            $digest,
            $ordinals,
        );
    }
}
