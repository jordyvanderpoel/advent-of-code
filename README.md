# Advent of Code

Advent of Code solutions in PHP, run through a Symfony console command.

## Setup

```bash
composer install
```

## Run

```bash
php bin/console aoc:solve --year=2026 --day=1          # part 1
php bin/console aoc:solve --year=2026 --day=1 --part2  # part 2
```

The command prints the answer and how long it took.

## Add a day

1. Save the puzzle input as `inputs/{year}/{DD}`, e.g. `inputs/2026/04`. Both parts read this file. Git ignores the inputs, because Advent of Code asks people not to share them.
2. Create `src/Solution/Year{YYYY}/Day{DD}.php` implementing `App\Solution\SolutionInterface`:

```php
namespace App\Solution\Year2026;

use App\Input\Input;
use App\Solution\SolutionInterface;

final class Day04 implements SolutionInterface
{
    public function solvePart1(Input $input): string|int { /* ... */ }
    public function solvePart2(Input $input): string|int { /* ... */ }
}
```

The command finds the class automatically; no config needed.

## Input helpers

| Method     | Returns                           |
|------------|-----------------------------------|
| `raw()`    | contents, trailing newline trimmed |
| `lines()`  | non-empty lines                   |
| `grid()`   | lines split into characters       |
| `ints()`   | every integer in the input        |
| `blocks()` | chunks separated by blank lines   |
