<?php

$n = (int) trim(fgets(STDIN));
$line = trim(fgets(STDIN));
$a = array_map('intval', explode(' ', $line));
$sum = array_sum($a);
$r = - $sum;
echo $r .PHP_EOL;
