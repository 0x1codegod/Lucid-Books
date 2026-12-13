<?php
declare(strict_types=1);

final class Product implements JsonSerializable
{
    public function __construct(private int $id, private string $name, private float $price, private string $secret = 'hidden') {}
    public function jsonSerialize(): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'price' => $this->price];   // you choose what leaves
    }
}
echo json_encode([new Product(1, 'Pen', 150.0), new Product(2, 'Lamp', 6500.0)]), "\n";
