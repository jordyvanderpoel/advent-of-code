<?php

declare(strict_types=1);

namespace App\Common;

final readonly class Coordinate
{
    public function __construct(
        public int $x,
        public int $y,
    ) {
    }

    public function offset(int $dx, int $dy): self
    {
        return new self($this->x + $dx, $this->y + $dy);
    }

    public function midpoint(self $other): self
    {
        return new self(
            intdiv($this->x + $other->x, 2),
            intdiv($this->y + $other->y, 2),
        );
    }

    public function __toString(): string
    {
        return $this->x . ',' . $this->y;
    }
}
