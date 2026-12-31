<?php

fscanf(STDIN,"%d %d",$a,$b);
$r = 6 - $a - $b;
if ($a === 2 && $b === 2) {
    echo '-1' . PHP_EOL;exit;
}
if (1 <= $r && $r <= 3) {
    echo $r . PHP_EOL;exit;
}
echo '-1' . PHP_EOL;
