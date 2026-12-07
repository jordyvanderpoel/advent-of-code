<?php

declare(strict_types=1);

namespace App\Input;

final readonly class Input
{
    public function __construct(private string $contents)
    {
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new \RuntimeException(\sprintf('Input file not found: %s', $path));
        }

        return new self(file_get_contents($path));
    }

    /** Full contents, trailing newlines trimmed. */
    public function raw(): string
    {
        return rtrim($this->contents, "\r\n");
    }

    /** @return list<string> Non-empty lines. */
    public function lines(): array
    {
        return array_values(array_filter(
            preg_split('/\R/', $this->raw()),
            static fn (string $line): bool => '' !== $line,
        ));
    }

    /** @return list<list<string>> Lines split into characters. */
    public function grid(): array
    {
        return array_map(str_split(...), $this->lines());
    }

    /** @return list<int> Every integer in the input. */
    public function ints(): array
    {
        preg_match_all('/-?\d+/', $this->contents, $matches);

        return array_map(intval(...), $matches[0]);
    }

    /** @return list<string> Chunks separated by blank lines. */
    public function blocks(): array
    {
        return preg_split('/\R\R+/', $this->raw());
    }
}
