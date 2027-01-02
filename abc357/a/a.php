<?php

fscanf(STDIN,"%d %d",$n,$m);
$a = array_map('intval', explode(' ', trim(fgets(STDIN))));
$r = 0;
for ($i = 0; $i < $n; $i++) {
    $m -= $a[$i];
    if ($m >= 0) {
        $r++;
    } else {
        break;
    }
}
echo $r . PHP_EOL;
