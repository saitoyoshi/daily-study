<?php

fscanf(STDIN,"%d %d %d",$n,$l,$r);
$a = range(1,$n);
function reverseRange($a,$l,$r) {
    $len = $r - $l + 1;
    $slice = array_slice($a,$l,$len);
    $rev = array_reverse($slice);
    array_splice($a,$l,$len,$rev);
    return $a;
}
$r = reverseRange($a,$l-1,$r-1);
echo implode(' ', $r) . PHP_EOL;
