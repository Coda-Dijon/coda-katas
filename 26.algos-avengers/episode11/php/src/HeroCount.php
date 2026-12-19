<?php

namespace Avengers;

// Un nom de héros et son nombre d'apparitions
final readonly class HeroCount
{
    public function __construct(
        public string $name,
        public int $count,
    ) {
    }
}
