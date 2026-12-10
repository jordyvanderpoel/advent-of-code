<?php

declare(strict_types=1);

namespace App\Solution\Year2026;

use App\Common\Coordinate;
use App\Input\Input;
use App\Solution\SolutionInterface;
use UnexpectedValueException;

final class Day07 implements SolutionInterface
{
    private const string TARGET = 'SHOVEL';

    /** @var array<string, array> */
    private array $instructions = [];

    /** @var array<string, Coordinate> Already resolved locations. */
    private array $found = [];

    public function solvePart1(Input $input): string|int
    {
        $this->instructions = $this->parse($input);
        $this->found = [];

        return (string) $this->find(self::TARGET);
    }

    public function solvePart2(Input $input): string|int
    {
        return 'TODO';
    }

    /**
     * @return array<
     *     string,
     *     array{type: 'at', at: Coordinate}|
     *     array{type: 'offset', from: string, dx: int, dy: int}|
     *     array{type: 'between', a: string, b: string}
     * >
     */
    private function parse(Input $input): array
    {
        $instructions = [];

        foreach ($input->lines(skipBlank: true) as $line) {
            if (preg_match('/^(\w+) is at (-?\d+),(-?\d+)$/', $line, $m)) {
                $instructions[$m[1]] = ['type' => 'at', 'at' => new Coordinate((int) $m[2], (int) $m[3])];
            } elseif (preg_match('/^(\w+) is ([+-]\d+),([+-]\d+) from (\w+)$/', $line, $m)) {
                $instructions[$m[1]] = ['type' => 'offset', 'from' => $m[4], 'dx' => (int) $m[2], 'dy' => (int) $m[3]];
            } elseif (preg_match('/^(\w+) is between (\w+) and (\w+)$/', $line, $m)) {
                $instructions[$m[1]] = ['type' => 'between', 'a' => $m[2], 'b' => $m[3]];
            } else {
                throw new UnexpectedValueException(sprintf('Cannot parse line: %s', $line));
            }
        }

        return $instructions;
    }

    private function find(string $target): Coordinate
    {
        if (isset($this->found[$target])) {
            return $this->found[$target];
        }

        $instruction = $this->instructions[$target];

        $location = match ($instruction['type']) {
            'at' => $instruction['at'],
            'offset' => $this->find($instruction['from'])->offset($instruction['dx'], $instruction['dy']),
            'between' => $this->find($instruction['a'])->midpoint($this->find($instruction['b'])),
        };

        return $this->found[$target] = $location;
    }
}
