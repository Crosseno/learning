<?php

declare(strict_types=1);

namespace Crosseno\Learning\Contract;

use Crosseno\Learning\Coverage\CoverageMask;
use Crosseno\Learning\Model\CoverageQuery;

interface CoverageIndexInterface
{
    public function query(CoverageQuery $query): CoverageMask;
}
