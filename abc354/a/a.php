<?php

fscanf(STDIN,"%d",$h);
$n = 0;
$i = 0;
while (1) {
    $n += 2 ** $i;
    // var_dump($n);
    if ($n > $h) {
        echo $i + 1 . PHP_EOL;exit;
    }
    $i++;
}
