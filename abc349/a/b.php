<?php

fscanf(STDIN, "%d", $n);
$sum = 0;
$a = array_map('intval',explode(' ', trim(fgets(STDIN))));
foreach ($a as $v) {
    $sum += $v;
}
$r = - $sum;
echo $r . PHP_EOL;
