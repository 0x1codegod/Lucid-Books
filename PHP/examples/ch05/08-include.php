<?php
declare(strict_types=1);

require __DIR__ . '/_helpers.php';                // stop with an error if the file is missing
require_once __DIR__ . '/_helpers.php';           // _once: skip it if already loaded
echo greet("Ada"), "\n";
echo SITE_NAME, "\n";

$settings = include __DIR__ . '/_settings.php';  // a file can hand back a value
echo $settings['currency'], " ", $settings['vat'], "\n";

$file = __DIR__ . '/_missing.php';
if (is_file($file)) {
    include $file;
} else {
    echo "Skipped: optional file not found\n";   // include only warns, require stops the script
}
