<?php
$input = '<script>alert("x")</script> & "quotes"';
echo htmlspecialchars($input, ENT_QUOTES), "\n";
echo strip_tags($input), "\n";
echo urlencode("a b&c=d/é"), "\n";
echo http_build_query(['q' => 'php 8', 'page' => 2]), "\n";
