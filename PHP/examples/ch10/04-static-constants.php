<?php
declare(strict_types=1);

class Money
{
    public const CURRENCY = 'NGN';
    private static int $created = 0;

    private function __construct(private int $kobo) { self::$created++; }

    public static function fromNaira(float $naira): static { return new static((int)round($naira * 100)); }
    public function add(Money $other): static { return new static($this->kobo + $other->kobo); }
    public function __toString(): string { return self::CURRENCY . ' ' . number_format($this->kobo / 100, 2); }
    public static function created(): int { return self::$created; }
}
$a = Money::fromNaira(19.99);
$b = Money::fromNaira(0.01);
echo $a->add($b), " ", Money::created(), "\n";       // integers avoid float rounding problems
