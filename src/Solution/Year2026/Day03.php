<?php

declare(strict_types=1);

namespace App\Solution\Year2026;

use App\Input\Input;
use App\Solution\SolutionInterface;

final class Day03 implements SolutionInterface
{
    private const string TREE = '#';

    /** @var list<list<string>> */
    private array $matrix = [];

    public function solvePart1(Input $input): string|int
    {
        $this->matrix = $input->grid();

        // Assuming square input
        $inputSize = count($this->matrix);
        $squares = 0;

        foreach ($this->matrix as $rowIndex => $row) {
            foreach ($row as $columnIndex => $cell) {
                if (self::TREE !== $cell) {
                    continue;
                }

                for ($i = 1; $i < $inputSize; ++$i) {
                    if (
                        $this->hasTree($rowIndex + $i, $columnIndex + $i) // Far corner
                        && $this->hasTree($rowIndex, $columnIndex + $i) // Horizontal corner
                        && $this->hasTree($rowIndex + $i, $columnIndex) // Vertical corner
                    ) {
                        ++$squares;
                    }
                }
            }
        }

        return $squares;
    }

    public function solvePart2(Input $input): string|int
    {
        $this->matrix = $input->grid();

        // Assuming square input
        $inputSize = count($this->matrix);
        $squares = 0;

        foreach ($this->matrix as $rowIndex => $row) {
            foreach ($row as $columnIndex => $cell) {
                if (self::TREE !== $cell) {
                    continue;
                }

                for ($i = 1; $i < $inputSize; ++$i) {
                    for ($j = 0; $j < $inputSize; ++$j) {
                        if (
                            $this->hasTree($rowIndex + $i + $j, $columnIndex + $j - $i) // Far corner
                            && $this->hasTree($rowIndex + $i, $columnIndex + $j) // Right corner
                            && $this->hasTree($rowIndex + $j, $columnIndex - $i) // Left corner
                        ) {
                            ++$squares;
                        }
                    }
                }
            }
        }

        return $squares;
    }

    private function hasTree(int $rowIndex, int $columnIndex): bool
    {
        return self::TREE === ($this->matrix[$rowIndex][$columnIndex] ?? null);
    }
}
