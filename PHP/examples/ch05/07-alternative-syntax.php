<?php
$products = [["Notebook", 800, true], ["Lamp", 6500, false]];
?>
<ul>
<?php foreach ($products as [$name, $price, $inStock]): ?>
  <li><?= htmlspecialchars($name) ?>: <?= number_format($price) ?><?php if (!$inStock): ?> (sold out)<?php endif ?></li>
<?php endforeach ?>
</ul>
