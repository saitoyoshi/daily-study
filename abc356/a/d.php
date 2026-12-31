<?php

fscanf(STDIN,"%d %d %d",$n,$l,$r);
$a = [];
for ($i = 1; $i < $l;$i++) {
    $a[] = $i;
}
for ($i = $r; $i >= $l; $i--) {
    $a[] = $i;
}
for ($i = $r+1;$i <= $n; $i++) {
    $a[] = $i;
}
echo implode(' ',$a) . PHP_EOL;
