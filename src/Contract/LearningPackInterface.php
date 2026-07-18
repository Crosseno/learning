<?php

declare(strict_types=1);

namespace Crosseno\Learning\Contract;

use Crosseno\Learning\Manifest\LearningPackManifest;

interface LearningPackInterface
{
    public function manifest(): LearningPackManifest;

    public function catalog(): LearningCatalogInterface;

    public function coverageIndex(): CoverageIndexInterface;
}
