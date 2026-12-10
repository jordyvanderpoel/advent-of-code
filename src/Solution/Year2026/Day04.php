<?php

declare(strict_types=1);

namespace App\Solution\Year2026;

use App\Input\Input;
use App\Solution\SolutionInterface;

final class Day04 implements SolutionInterface
{
    private const string UNKNOWN = '?';

    public function solvePart1(Input $input): string|int
    {
        $numInstructions = 0;

        foreach ($input->grid() as $barcode) {
            $numInstructions += $this->minInstructions($barcode);
        }

        return $numInstructions;
    }

    public function solvePart2(Input $input): string|int
    {
        $barcode = str_split(implode('', $input->lines(skipBlank: true)));

        return $this->minInstructions($barcode);
    }

    /**
     * @param list<string> $barcode
     */
    private function minInstructions(array $barcode): int
    {
        for ($period = 1; ; ++$period) {
            if ($this->fitsPeriod($barcode, $period)) {
                return $period;
            }
        }
    }

    /**
     * @param list<string> $barcode
     */
    private function fitsPeriod(array $barcode, int $period): bool
    {
        $slots = [];

        foreach ($barcode as $position => $color) {
            if (self::UNKNOWN === $color) {
                continue;
            }

            $slot = $position % $period;

            if (isset($slots[$slot]) && $slots[$slot] !== $color) {
                return false;
            }
            $slots[$slot] = $color;
        }

        return true;
    }
}
