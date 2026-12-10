<?php

declare(strict_types=1);

namespace App\Input;

use OutOfBoundsException;
use RuntimeException;

final readonly class Input
{
    public function __construct(private string $contents)
    {
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new RuntimeException(sprintf('Input file not found: %s', $path));
        }

        return new self(file_get_contents($path));
    }

    /** Full contents, trailing newlines trimmed. */
    public function raw(): string
    {
        return rtrim($this->contents, "\r\n");
    }

    /** @return list<string> Lines, optionally without the intermediate blank ones. */
    public function lines(bool $skipBlank = false): array
    {
        $lines = preg_split('/\R/', $this->raw());

        if (!$skipBlank) {
            return $lines;
        }

        return array_values(array_filter(
            $lines,
            static fn (string $line): bool => '' !== $line,
        ));
    }

    /** @return list<list<string>> Lines split into characters. */
    public function grid(bool $skipBlankLines = true): array
    {
        return array_map(str_split(...), $this->lines(skipBlank: $skipBlankLines));
    }

    /** @return list<int> Every integer in the input. */
    public function ints(): array
    {
        preg_match_all('/-?\d+/', $this->contents, $matches);

        return array_map(intval(...), $matches[0]);
    }

    /** Value of a "Key: value" line, matching the key case-insensitively. */
    public function get(string $key): string
    {
        foreach ($this->lines(skipBlank: true) as $line) {
            $parts = explode(':', $line, 2);

            if (2 === count($parts) && 0 === strcasecmp(trim($parts[0]), trim($key))) {
                return trim($parts[1]);
            }
        }

        throw new OutOfBoundsException(sprintf('Key not found in input: %s', $key));
    }

    /** @return list<string> Chunks separated by blank lines. */
    public function blocks(): array
    {
        return preg_split('/\R\R+/', $this->raw());
    }
}
