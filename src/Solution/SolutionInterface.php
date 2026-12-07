<?php

declare(strict_types=1);

namespace App\Solution;

use App\Input\Input;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

/**
 * Implement per day as App\Solution\Year{YYYY}\Day{DD}.
 */
#[AutoconfigureTag]
interface SolutionInterface
{
    public function solvePart1(Input $input): string|int;

    public function solvePart2(Input $input): string|int;
}
