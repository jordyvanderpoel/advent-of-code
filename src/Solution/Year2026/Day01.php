<?php

declare(strict_types=1);

namespace App\Solution\Year2026;

use App\Input\Input;
use App\Solution\SolutionInterface;

final class Day01 implements SolutionInterface
{
    public function solvePart1(Input $input): string|int
    {
        // Multiply the 3 numbers that occur most often.
        return $this->multiplyTopThree($input, static fn (int $a, int $b): int => $b <=> $a);
    }

    public function solvePart2(Input $input): string|int
    {
        // Multiply the 3 numbers that occur least often.
        return $this->multiplyTopThree($input, static fn (int $a, int $b): int => $a <=> $b);
    }

    /**
     * @param callable(int, int): int $compareCounts
     */
    private function multiplyTopThree(Input $input, callable $compareCounts): int
    {
        $counts = array_count_values(array_map(intval(...), $input->lines(skipBlank: true)));
        uasort($counts, $compareCounts);

        return (int) array_product(array_slice(array_keys($counts), 0, 3));
    }
}
