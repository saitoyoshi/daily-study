<?php

$s = trim(fgets(STDIN));
if (!ctype_upper($s[0])) {
    sayNo();
}
for ($i = 1; $i < strlen($s); $i++) {
    if (!ctype_lower($s[$i])) {
       sayNo();
    }
}
echo 'Yes'.PHP_EOL;

function sayNo() {
    echo 'No'.PHP_EOL;
    exit;
}
