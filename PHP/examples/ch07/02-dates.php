<?php
$d = new DateTimeImmutable('2026-12-25 09:30:00', new DateTimeZone('Africa/Lagos'));
echo $d->format('l, j F Y \a\t H:i'), "\n";
echo $d->format('Y-m-d'), " ", $d->format('N'), " ", $d->format('t'), "\n";
$next = $d->modify('+10 days');
echo $next->format('D j M'), "\n";
$diff = (new DateTimeImmutable('2026-01-01'))->diff(new DateTimeImmutable('2026-12-31'));
echo $diff->days, " days, ", $diff->m, " months\n";
echo $d->setTimezone(new DateTimeZone('UTC'))->format('H:i e'), "\n";
echo date('Y-m-d', 86400 * 365), "\n";                  // from a timestamp (seconds since 1970)
echo date('D', strtotime('2026-12-25')), "\n";
var_dump(checkdate(2, 30, 2026), DateTimeImmutable::createFromFormat('d/m/Y', '25/12/2026')->format('Y-m-d'));
