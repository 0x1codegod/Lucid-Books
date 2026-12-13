<?php
declare(strict_types=1);

interface Payable { public function amountDue(): float; }

trait HasVat
{
    public function withVat(float $rate = 0.075): float { return round($this->amountDue() * (1 + $rate), 2); }
}

class Invoice implements Payable
{
    use HasVat;
    public function __construct(private float $net) {}
    public function amountDue(): float { return $this->net; }
}

function collect(Payable $p): string { return "Collect " . number_format($p->amountDue(), 2); }
$inv = new Invoice(1000);
echo collect($inv), " / with VAT ", $inv->withVat(), "\n";
var_dump($inv instanceof Payable, in_array('HasVat', class_uses($inv)));
