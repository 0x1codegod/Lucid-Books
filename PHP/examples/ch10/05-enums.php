<?php
declare(strict_types=1);

enum Status: string
{
    case Pending = 'pending';
    case Shipped = 'shipped';
    case Delivered = 'delivered';

    public function label(): string { return ucfirst($this->value); }
    public function isFinal(): bool { return $this === self::Delivered; }
}
$s = Status::from('shipped');
echo $s->name, " ", $s->value, " ", $s->label(), "\n";
var_dump(Status::tryFrom('lost'), $s->isFinal());
echo implode(", ", array_map(fn(Status $c) => $c->label(), Status::cases())), "\n";
try { Status::from('lost'); } catch (ValueError $e) { echo get_class($e), "\n"; }
