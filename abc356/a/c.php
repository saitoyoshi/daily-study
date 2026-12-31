<?php

fscanf(STDIN,"%d %d %d",$n,$l,$r);
$a = range(1,$n);
while ($l < $r) {
    [$a[$l-1],$a[$r-1]] = [$a[$r-1],$a[$l-1]];
    $l++;
    $r--;
}
echo implode(' ',$a) . PHP_EOL;
