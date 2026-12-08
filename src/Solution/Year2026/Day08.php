<?php

declare(strict_types=1);

namespace App\Solution\Year2026;

use App\Input\Input;
use App\Solution\SolutionInterface;

final class Day08 implements SolutionInterface
{
    public function solvePart1(Input $input): string|int
    {
        $seed = $input->get('seed');
        $passwordStart = (int) $input->get('password start');
        $passwordLength = (int) $input->get('password length');

        for ($i = 0; strlen($seed) < $passwordStart + $passwordLength; $i++) {
            $suffix = strrev(substr($seed, $i, $i + 1));
            $seed = $seed . $suffix;
        }

        return substr($seed, $passwordStart - 1, $passwordLength);
    }

    public function solvePart2(Input $input): string|int
    {
        return 'TODO';
    }
}
