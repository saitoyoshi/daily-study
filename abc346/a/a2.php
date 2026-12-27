<?php

$N = trim(fgets(STDIN));
$line = trim(fgets(STDIN));
$nums = array_map('intval', explode(' ', $line));
$ans = [];
for ($i = 0; $i < $N-1; $i++) {
    $ans[] = $nums[$i] * $nums[$i+1];
}
echo implode(' ', $ans) . PHP_EOL;
