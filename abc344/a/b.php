<?php

$s = trim(fgets(STDIN));
$sepaCnt = 0;
for ($i = 0; $i < strlen($s); $i++) {
    if ($s[$i] === '|') {
        $sepaCnt++;
    }
    if ($sepaCnt !== 1 && $s[$i] !== '|') {
        echo $s[$i];
    }
}
echo PHP_EOL;
