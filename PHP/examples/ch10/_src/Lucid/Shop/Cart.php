<?php
declare(strict_types=1);

namespace Lucid\Shop;

final class Cart
{
    private array $lines = [];

    public function add(string $sku, int $qty = 1): static
    {
        $this->lines[$sku] = ($this->lines[$sku] ?? 0) + $qty;
        return $this;                       // returning $this lets calls chain
    }

    public function count(): int { return array_sum($this->lines); }
}
