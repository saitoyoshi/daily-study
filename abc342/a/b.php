<?php

$s = trim(fgets(STDIN));
for ($i = 0; $i < strlen($s)-2; $i++) {
    if ($s[$i] != $s[$i+1] && $s[$i+1] != $s[$i+2]) {
        echo $i+2 . PHP_EOL;exit;
    } else if ($s[$i] != $s[$i+1] && $s[$i+1] === $s[$i+2]) {
        echo $i+1 . PHP_EOL;exit;
    } else if ($s[$i] === $s[$i+1] && $s[$i+1] !== $s[$i+2] ) {
        echo $i + 3 . PHP_EOL;exit;
    }
}
