<?php

namespace Avengers;

class RepairStack
{
    /** @var string[] */
    private array $items = [];
    private int $count = 0;

    public function push(string $suitName): void
    {
        $this->items[$this->count] = $suitName;
        $this->count++;
    }

    // Retourne null si la pile est vide
    public function pop(): ?string
    {
        if ($this->count === 0) {
            return null;
        }
        $this->count--;
        return $this->items[$this->count];
    }
}
