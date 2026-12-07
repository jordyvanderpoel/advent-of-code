<?php

declare(strict_types=1);

namespace App\Command;

use App\Input\Input;
use App\Solution\SolutionInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;
use Symfony\Component\DependencyInjection\ServiceLocator;

#[AsCommand(name: 'aoc:solve', description: 'Run an Advent of Code solution')]
final class SolveCommand
{
    /**
     * @param ServiceLocator<SolutionInterface> $solutions
     */
    public function __construct(
        #[AutowireLocator(SolutionInterface::class)]
        private readonly ServiceLocator $solutions,
        #[Autowire('%kernel.project_dir%/inputs')]
        private readonly string $inputDir,
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
        #[Option(description: 'Year, e.g. 2025')] ?int $year = null,
        #[Option(description: 'Day, 1-25')] ?int $day = null,
        #[Option(description: 'Run part 2 instead of part 1')] bool $part2 = false,
    ): int {
        if (null === $year || null === $day) {
            $io->error('Both --year and --day are required.');

            return Command::INVALID;
        }

        $class = \sprintf('App\\Solution\\Year%d\\Day%02d', $year, $day);
        if (!$this->solutions->has($class)) {
            $io->error(\sprintf('No solution found: %s', $class));

            return Command::FAILURE;
        }

        try {
            $input = Input::fromFile(\sprintf('%s/%d/%02d', $this->inputDir, $year, $day));
        } catch (\RuntimeException $e) {
            $io->error($e->getMessage());

            return Command::FAILURE;
        }

        $solution = $this->solutions->get($class);
        $part = $part2 ? 2 : 1;

        $start = hrtime(true);
        $answer = $part2 ? $solution->solvePart2($input) : $solution->solvePart1($input);
        $ms = (hrtime(true) - $start) / 1e6;

        $io->writeln(\sprintf('<info>%d day %d part %d:</info> %s', $year, $day, $part, $answer));
        $io->writeln(\sprintf('<comment>(%.2f ms)</comment>', $ms));

        return Command::SUCCESS;
    }
}
