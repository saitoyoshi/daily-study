<?php

fscanf(STDIN, "%d %d", $n, $k);
$s = trim(fgets(STDIN));
$a = array_map('intval',explode(' ', $s));
$r = [];
foreach ($a as $v) {
    if ($v % $k === 0) {
        $r[] = intdiv($v, $k);
    }
}
echo implode(' ', $r) . PHP_EOL;
