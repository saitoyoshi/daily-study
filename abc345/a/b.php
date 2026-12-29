<?php

$s = trim(fgets(STDIN));
if ($s[0] !== '<') {
    echo 'No' .PHP_EOL;
    exit;
}
if ($s[strlen($s)-1] !== '>') {
    echo 'No' . PHP_EOL;
    exit;
}
for ($i = 1; $i < strlen($s)-1; $i++) {
    if ($s[$i] !== '=') {
        echo 'No' . PHP_EOL;
        exit;
    }
}
echo 'Yes' . PHP_EOL;
