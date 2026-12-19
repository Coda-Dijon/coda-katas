<?php

namespace Planets;

final readonly class Planet
{
    /**
     * @param Planet[] $satellites
     */
    public function __construct(
        public string $name,
        public array $satellites = [],
    ) {
    }
}
