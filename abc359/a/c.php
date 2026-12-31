<?php

$n = (int)trim(fgets(STDIN));
$a = [];
for ($i=0;$i<$n;$i++) {
    $a[] = trim(fgets(STDIN));
}
$r = count(array_filter($a,fn($v) => $v === 'Takahashi'));
echo $r . PHP_EOL;
