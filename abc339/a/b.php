<?php

$s = trim(fgets(STDIN));
$exploded = explode('.', $s);
echo $exploded[array_key_last($exploded)] . PHP_EOL;
