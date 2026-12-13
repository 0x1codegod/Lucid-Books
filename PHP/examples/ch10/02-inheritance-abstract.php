<?php
declare(strict_types=1);

abstract class Shape
{
    abstract public function area(): float;
    public function describe(): string { return static::class . " with area " . number_format($this->area(), 2); }
}
class Rectangle extends Shape
{
    public function __construct(protected float $w, protected float $h) {}
    public function area(): float { return $this->w * $this->h; }
}
final class Square extends Rectangle
{
    public function __construct(float $side) { parent::__construct($side, $side); }
}
echo (new Rectangle(2, 3.5))->describe(), "\n";
echo (new Square(4))->describe(), "\n";
var_dump(new Square(1) instanceof Shape);
try { new Shape(); } catch (Error $e) { echo $e->getMessage(), "\n"; }
