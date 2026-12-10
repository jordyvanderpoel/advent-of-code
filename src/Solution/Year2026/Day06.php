<?php

declare(strict_types=1);

namespace App\Solution\Year2026;

use App\Input\Input;
use App\Solution\SolutionInterface;

final class Day06 implements SolutionInterface
{
    public function solvePart1(Input $input): string|int
    {
        $instructions = $input->lines(skipBlank: true);

        $connections = [];

        foreach ($instructions as $instruction) {
            [$mainLight, $rest] = explode('-', $instruction);
            $mainLight = (int) $mainLight;

            foreach (array_map('intval', explode(',', $rest)) as $light) {
                $connections[$mainLight][$light] = true;
                $connections[$light][$mainLight] = true;
            }
        }

        while (count($connections) > 1) {
            $outerRing = array_keys(array_filter($connections, fn (array $neighbours) => count($neighbours) < 4));

            foreach ($outerRing as $light) {
                foreach (array_keys($connections[$light]) as $neighbour) {
                    unset($connections[$neighbour][$light]);
                }

                unset($connections[$light]);
            }
        }

        return array_key_first($connections);
    }

    public function solvePart2(Input $input): string|int
    {
        return 'TODO';
    }
}
