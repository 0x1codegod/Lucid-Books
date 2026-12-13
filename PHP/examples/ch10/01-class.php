<?php
declare(strict_types=1);

class Product
{
    public function __construct(
        public readonly string $name,           // constructor promotion: declare and assign in one go
        private float $price,
        private int $stock = 0,
    ) {
        if ($price < 0) throw new InvalidArgumentException("Price cannot be negative");
    }

    public function price(): float { return $this->price; }

    public function sell(int $qty): void
    {
        if ($qty > $this->stock) throw new DomainException("Only {$this->stock} left");
        $this->stock -= $qty;
    }

    public function stock(): int { return $this->stock; }
}

$p = new Product("Notebook", 800.0, 10);
$p->sell(3);
echo $p->name, " ", $p->price(), " ", $p->stock(), "\n";
try { $p->sell(50); } catch (DomainException $e) { echo "Error: ", $e->getMessage(), "\n"; }
try { $p->name = "x"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
try { new Product("Bad", -1.0); } catch (InvalidArgumentException $e) { echo $e->getMessage(), "\n"; }
