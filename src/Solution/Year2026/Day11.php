<?php

declare(strict_types=1);

namespace App\Solution\Year2026;

use App\Input\Input;
use App\Solution\SolutionInterface;

final class Day11 implements SolutionInterface
{
    private const int START = 2026;

    public function solvePart1(Input $input): string|int
    {
        $acc = self::START;
        foreach ($input->lines(skipBlank: true) as $line) {
            $acc = $this->processInstruction($acc, $line);
        }

        return $acc;
    }

    public function solvePart2(Input $input): string|int
    {
        return 'TODO';
    }

    private function processInstruction(int $acc, string $line): int
    {
        preg_match('/^acc = (?:acc \+ (-?\d+)|(-?\d+) - acc)(?: if acc ([<>]) (-?\d+))?$/', $line, $m);

        if (isset($m[3]) && $m[3] !== '') {
            $y = (int) $m[4];
            if ($m[3] === '<' ? $acc >= $y : $acc <= $y) {
                return $acc;
            }
        }

        return $m[1] !== '' ? $acc + (int) $m[1] : (int) $m[2] - $acc;
    }
}
