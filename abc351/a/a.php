<?php

$line1 = trim(fgets(STDIN));
$line2 = trim(fgets(STDIN));
$a = array_map('intval', explode(' ', $line1));
$sum1 = array_sum($a);
$b = array_map('intval', explode(' ', $line2));
$sum2 = array_sum($b);

$r = $sum1 - $sum2 + 1;
echo $r . PHP_EOL;
