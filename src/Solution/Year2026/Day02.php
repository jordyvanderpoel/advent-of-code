<?php

declare(strict_types=1);

namespace App\Solution\Year2026;

use App\Input\Input;
use App\Solution\SolutionInterface;

final class Day02 implements SolutionInterface
{
    /** DISTANCE[from][to] = distance to the next waypoint; same waypoint is a full lap. */
    private const array DISTANCE = [
        'r' => ['r' => 6, 'o' => 1, 'y' => 2, 'g' => 3, 'b' => 4, 'v' => 5],
        'o' => ['r' => 5, 'o' => 6, 'y' => 1, 'g' => 2, 'b' => 3, 'v' => 4],
        'y' => ['r' => 4, 'o' => 5, 'y' => 6, 'g' => 1, 'b' => 2, 'v' => 3],
        'g' => ['r' => 3, 'o' => 4, 'y' => 5, 'g' => 6, 'b' => 1, 'v' => 2],
        'b' => ['r' => 2, 'o' => 3, 'y' => 4, 'g' => 5, 'b' => 6, 'v' => 1],
        'v' => ['r' => 1, 'o' => 2, 'y' => 3, 'g' => 4, 'b' => 5, 'v' => 6],
    ];

    private const int FULL_LAP = 6;

    /** Visit order for part 2. */
    private const array SORT_ORDER = ['r', 'v', 'b', 'g', 'y', 'o'];

    public function solvePart1(Input $input): string|int
    {
        $total = 0;
        $current = 'r';

        foreach (str_split($input->raw()) as $char) {
            $total += self::DISTANCE[$current][$char];
            $current = $char;
        }

        return $total;
    }

    /**
     * Visiting the waypoints in sorted order means: one hop to each new colour,
     * then a full lap for every repeat of it. So counting is enough, no sort needed.
     */
    public function solvePart2(Input $input): string|int
    {
        $counts = array_count_values(str_split($input->raw()));
        $total = 0;
        $current = 'r';

        foreach (self::SORT_ORDER as $colour) {
            $count = $counts[$colour] ?? 0;
            if (0 === $count) {
                continue;
            }

            $total += self::DISTANCE[$current][$colour] + ($count - 1) * self::FULL_LAP;
            $current = $colour;
        }

        return $total;
    }
}
