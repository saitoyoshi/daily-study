<?php

$s = trim(fgets(STDIN));
$n = strlen($s);
$expected = ($n >= 3) ? '<'.str_repeat('=',$n-2) . '>' : "";
echo ($s === $expected) ? 'Yes'. PHP_EOL : 'No' . PHP_EOL;
