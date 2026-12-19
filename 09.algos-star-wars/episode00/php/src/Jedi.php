<?php

namespace Midichlorians;

final readonly class Jedi
{
    public function __construct(
        public string $name,
        public int $midichlorians,
    ) {
    }
}
