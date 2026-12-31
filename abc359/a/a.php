<?php

$n = (int)trim(fgets(STDIN));
$r = 0;
for ($i = 0; $i < $n; $i++) {
    $s = trim(fgets(STDIN));
    if ($s === 'Takahashi') {
        $r++;
    }
}
echo $r . PHP_EOL;
