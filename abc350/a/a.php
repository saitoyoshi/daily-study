<?php

$s = trim(fgets(STDIN));
$num = (int)substr($s, -3);
// var_dump($num);
if (1 <= $num && $num <= 349 && $num !== 316) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}
