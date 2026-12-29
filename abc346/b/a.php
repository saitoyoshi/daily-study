<?php

fscanf(STDIN, "%d %d", $w, $b);
$len = $w+$b;
$t = "wbwbwwbwbwbw";
for ($i = 0; $i < 12; $i++) {
    $cw = 0;
    $cb = 0;
    for ($j = 0; $j < $len; $j++) {
        $ch = $t[($i+$j)%12];
        if ($ch === 'w') {
            $cw++;
        } else {
            $cb++;
        }
    }
    if ($cw === $w && $cb === $b) {
        echo 'Yes'.PHP_EOL;
        exit;
    }
}
echo 'No'.PHP_EOL;
