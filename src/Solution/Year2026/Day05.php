<?php

declare(strict_types=1);

namespace App\Solution\Year2026;

use App\Input\Input;
use App\Solution\SolutionInterface;

final class Day05 implements SolutionInterface
{
    public function solvePart1(Input $input): string|int
    {
        $buttons = explode(' ', $input->raw());
        $seen = [0 => true];
        $frontier = [0];

        for ($press = 0; $press < 3; $press++) {
            $next = [];
            foreach ($frontier as $value) {
                foreach ($buttons as $button) {
                    $n = $this->applyButton($value, $button);
                    $seen[$n] = true;
                    $next[$n] = true;
                }
            }
            $frontier = array_keys($next);
        }

        return array_sum(array_keys($seen));
    }

    public function solvePart2(Input $input): string|int
    {
        return 'TODO';
    }

    private function applyButton(int $current, string $button): int
    {
        $button = trim($button, '[]');

        if ($button === 'oct') {
            return (int) decoct($current);
        } elseif ($button === 'bksp') {
            return intdiv($current, 10);
        } elseif (str_starts_with($button, '*')) {
            return $current * (int) substr($button, 1);
        } elseif (str_starts_with($button, '/')) {
            return intdiv($current, (int) substr($button, 1));
        } elseif (str_contains($button, '->')) {
            [$search, $replace] = explode('->', $button);

            return (int) str_replace($search, $replace, (string) $current);
        } else {
            return (int) ($current === 0 ? $button : $current . $button);
        }
    }
}
