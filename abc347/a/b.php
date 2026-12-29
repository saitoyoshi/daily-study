<?php

fscanf(STDIN, "%d %d", $n,$k);
$a = array_map('intval', explode(' ',trim(fgets(STDIN))));
$r = array_map(fn($v) => intdiv($v,$k), array_filter($a,fn($v) => $v % $k === 0));
echo implode(' ', $r) . PHP_EOL;
