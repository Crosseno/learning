<?php

declare(strict_types=1);

namespace Crosseno\Learning\Tests\Unit;

use Crosseno\Clues\Model\ClueId;
use Crosseno\Learning\Model\Ambiguity;
use Crosseno\Learning\Model\CefrLevel;
use Crosseno\Learning\Model\Confidence;
use Crosseno\Learning\Model\CoverageQuery;
use Crosseno\Learning\Model\LanguagePair;
use Crosseno\Learning\Model\SenseMapping;
use Crosseno\Learning\Model\TranslationEquivalence;
use Crosseno\Learning\Selection\InMemoryLearningCatalog;
use Crosseno\Learning\Tests\Support\Fixtures;
use Crosseno\Lexicon\Language\LanguageCode;
use PHPUnit\Framework\TestCase;

final class LearningContractsTest extends TestCase
{
    public function testDirectionalityIsNotSymmetric(): void
    {
        $answer = Fixtures::answer('cat');
        $catalog = new InMemoryLearningCatalog([Fixtures::clue('cat-pl', $answer)]);

        self::assertTrue($catalog->hasApprovedClue($answer, new CoverageQuery(Fixtures::pair(), CefrLevel::A1)));
        self::assertFalse($catalog->hasApprovedClue($answer, new CoverageQuery(Fixtures::pair()->reverse(), CefrLevel::A1)));
        self::assertFalse(Fixtures::pair()->equals(new LanguagePair(new LanguageCode('pl'), new LanguageCode('en'))));
    }

    public function testProficiencyIsACeilingAndNotFrequencyDerived(): void
    {
        $answer = Fixtures::answer('cat');
        $catalog = new InMemoryLearningCatalog([
            Fixtures::clue('a2', $answer, level: CefrLevel::A2),
            Fixtures::clue('b1', $answer, level: CefrLevel::B1),
        ]);

        self::assertSame(['a2'], array_map(
            static fn($clue): string => $clue->clueId->value,
            $catalog->eligible(new CoverageQuery(Fixtures::pair(), CefrLevel::A2)),
        ));
        self::assertSame(6, CefrLevel::C2->rank());
    }

    public function testMissingUnapprovedAndNonEquivalentMappingsAreRejected(): void
    {
        $answer = Fixtures::answer('bank');
        $unapproved = new SenseMapping(Fixtures::sense('bank-1'), Fixtures::sense('brzeg'), TranslationEquivalence::Exact, false);
        $none = new SenseMapping(Fixtures::sense('bank-2'), Fixtures::sense('none'), TranslationEquivalence::None, true);
        $missing = Fixtures::clue('missing-real', $answer);
        $missing = new \Crosseno\Learning\Model\LearningClue(
            $missing->clueId,
            $missing->answerKey,
            $missing->languages,
            $missing->proficiency,
            $missing->type,
            null,
            $missing->confidence,
            $missing->ambiguity,
        );
        $catalog = new InMemoryLearningCatalog([
            $missing,
            Fixtures::clue('unapproved', $answer, $unapproved),
            Fixtures::clue('none', $answer, $none),
        ]);

        self::assertFalse($catalog->hasApprovedClue($answer, new CoverageQuery(Fixtures::pair(), CefrLevel::C2)));
    }

    public function testThresholdsRecentUsageAndExclusionsAreApplied(): void
    {
        $answer = Fixtures::answer('cat');
        $catalog = new InMemoryLearningCatalog([
            Fixtures::clue('low-confidence', $answer, confidence: 7_999, ambiguity: 100),
            Fixtures::clue('ambiguous', $answer, confidence: 9_000, ambiguity: 2_001),
            Fixtures::clue('recent', $answer, confidence: 9_000, ambiguity: 100),
        ]);
        $query = new CoverageQuery(
            Fixtures::pair(),
            CefrLevel::C2,
            minimumConfidence: new Confidence(8_000),
            maximumAmbiguity: new Ambiguity(2_000),
            recentClueIds: [new ClueId('recent')],
        );

        self::assertSame([], $catalog->eligible($query));
        self::assertSame([], $catalog->eligible(new CoverageQuery(
            Fixtures::pair(),
            CefrLevel::C2,
            excludedAnswerKeys: [$answer],
        )));
    }
}
