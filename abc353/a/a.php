<?php

$n = (int)trim(fgets(STDIN));
$line = trim(fgets(STDIN));
$a = array_map('intval', explode(' ', $line));
$first = $a[0];
for ($i = 1; $i < $n; $i++) {
    if ($first < $a[$i]) {
        echo ($i+1) . PHP_EOL;exit;
    }
}
echo '-1' . PHP_EOL;
