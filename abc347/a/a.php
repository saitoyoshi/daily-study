<?php

$s = trim(fgets(STDIN));
[$n,$k] = array_map('intval',explode(" ", $s));
$s2 = trim(fgets(STDIN));
$a = array_map('intval', explode(" " ,$s2));
$r = [];
foreach ($a as $v) {
    if ($v % $k === 0) {
        $r[] = $v / $k;
    }
}
// var_dump($r);
echo implode(' ', $r) . PHP_EOL;
