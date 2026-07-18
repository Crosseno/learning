<?php

declare(strict_types=1);

namespace Crosseno\Learning\Tests\Support;

use Crosseno\Clues\Model\ClueId;
use Crosseno\Clues\Model\ClueType;
use Crosseno\Learning\Model\Ambiguity;
use Crosseno\Learning\Model\CefrLevel;
use Crosseno\Learning\Model\Confidence;
use Crosseno\Learning\Model\LanguagePair;
use Crosseno\Learning\Model\LearningClue;
use Crosseno\Learning\Model\SenseMapping;
use Crosseno\Learning\Model\TranslationEquivalence;
use Crosseno\Lexicon\Identity\StableAnswerKey;
use Crosseno\Lexicon\Identity\StableKeyAlgorithmVersion;
use Crosseno\Lexicon\Identity\StableKeyFactory;
use Crosseno\Lexicon\Identity\StableSenseKey;
use Crosseno\Lexicon\Language\LanguageCode;

final class Fixtures
{
    public static function pair(): LanguagePair
    {
        return new LanguagePair(new LanguageCode('en'), new LanguageCode('pl'));
    }

    public static function answer(string $value): StableAnswerKey
    {
        return (new StableKeyFactory())->answer('test', [$value], StableKeyAlgorithmVersion::v1());
    }

    public static function sense(string $value): StableSenseKey
    {
        return (new StableKeyFactory())->sense('test', [$value], StableKeyAlgorithmVersion::v1());
    }

    public static function clue(
        string $id,
        StableAnswerKey $answer,
        ?SenseMapping $mapping = null,
        CefrLevel $level = CefrLevel::A1,
        int $confidence = 9_000,
        int $ambiguity = 500,
        ?LanguagePair $pair = null,
        ClueType $type = ClueType::Translation,
    ): LearningClue {
        return new LearningClue(
            new ClueId($id),
            $answer,
            $pair ?? self::pair(),
            $level,
            $type,
            $mapping ?? new SenseMapping(self::sense($id . '-answer'), self::sense($id . '-clue'), TranslationEquivalence::Exact, true),
            new Confidence($confidence),
            new Ambiguity($ambiguity),
        );
    }
}
