<?php

declare(strict_types=1);

namespace App\Solution\Year2026;

use App\Input\Input;
use App\Solution\SolutionInterface;
use SplQueue;

final class Day10 implements SolutionInterface
{
    private const string PATH = '.';
    private const string CRYSTAL = '#';
    private const string ROBOT = '@';
    private const string SHELTER = 'S';

    public function solvePart1(Input $input): string|int
    {
        $maps = [[]];
        foreach ($input->grid(skipBlankLines: false) as $line) {
            if ($line === []) {
                $maps[] = [];
                continue;
            }
            $maps[array_key_last($maps)][] = $line;
        }

        return (int) array_product(
            array_map(
                fn ($map) => array_sum($this->shortestPaths($map)),
                $maps,
            ),
        );
    }

    public function solvePart2(Input $input): string|int
    {
        return 'TODO';
    }

    /** @return list<?int> Steps from each '@' to the nearest 'S' (null if unreachable). */
    private function shortestPaths(array $map): array
    {
        $results = [];

        foreach ($map as $y => $row) {
            foreach ($row as $x => $cell) {
                if ($cell === self::ROBOT) {
                    $results[] = $this->bfs($map, $y, $x);
                }
            }
        }

        return $results;
    }

    private function bfs(array $map, int $sy, int $sx): ?int
    {
        $queue = new SplQueue();
        $queue->enqueue([$sy, $sx, 0]);
        $seen = ["$sy,$sx" => true];

        while (!$queue->isEmpty()) {
            [$y, $x, $steps] = $queue->dequeue();

            if ($map[$y][$x] === self::SHELTER) {
                return $steps;
            }

            foreach ([[-1, 0], [1, 0], [0, -1], [0, 1]] as [$dy, $dx]) {
                $ny = $y + $dy;
                $nx = $x + $dx;

                if (($map[$ny][$nx] ?? self::CRYSTAL) === self::CRYSTAL || isset($seen["$ny,$nx"])) {
                    continue;
                }

                $seen["$ny,$nx"] = true;
                $queue->enqueue([$ny, $nx, $steps + 1]);
            }
        }

        return null;
    }
}
