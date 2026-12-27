<?php

$line = trim(fgets(STDIN));
$arr = array_map('intval',explode(' ', $line));
$a = $arr[0];
$b = $arr[1];
$d = $arr[2];
for ($i = $a; $i <= $b; $i+=$d) {
    if ($i === $b) {
        echo $i . PHP_EOL;
    } else {
        echo $i . ' ';
    }
}
