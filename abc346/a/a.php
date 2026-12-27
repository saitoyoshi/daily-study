<?php

$N = fgets(STDIN);
$line = fgets(STDIN);
$trimmed = trim($line);
$nums = $trimmed === '' ? [] : array_map('intval',explode(' ', $trimmed));

for ($i = 0; $i < $N-2; $i++) {
    $added = $nums[$i] * $nums[$i+1];
    echo $added;
    echo ' ';
}
$added = $nums[$i] * $nums[$i+1];
echo $added;
echo PHP_EOL;
