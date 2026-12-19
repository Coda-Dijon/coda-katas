<?php

namespace Avengers;

final readonly class Avenger
{
    public function __construct(
        public string $name,
        public int $power,
    ) {
    }
}
