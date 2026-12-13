<?php
declare(strict_types=1);

final class Account
{
    private array $history = [];
    public function __construct(private int $balance = 0) {}

    public function deposit(int $amount): void
    {
        if ($amount <= 0) throw new InvalidArgumentException("Deposit must be positive");
        $this->balance += $amount;
        $this->history[] = "+$amount";
    }
    public function withdraw(int $amount): void
    {
        if ($amount > $this->balance) throw new DomainException("Insufficient funds");
        $this->balance -= $amount;
        $this->history[] = "-$amount";
    }
    public function balance(): int { return $this->balance; }
    public function history(): string { return implode(" ", $this->history); }
}
$a = new Account(100);
$a->deposit(50);
$a->withdraw(30);
try { $a->withdraw(500); } catch (DomainException $e) { echo $e->getMessage(), "\n"; }
echo $a->balance(), " [", $a->history(), "]\n";
