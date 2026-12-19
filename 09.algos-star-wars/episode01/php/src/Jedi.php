<?php

namespace Skywalker;

final readonly class Jedi
{
    /**
     * @param Jedi[] $children
     */
    public function __construct(
        public string $name,
        public int $power,
        public array $children = [],
    ) {
    }
}
