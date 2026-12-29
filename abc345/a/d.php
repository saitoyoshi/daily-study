<?php

$s = trim(fgets(STDIN));
echo preg_match('/^<=+>$/', $s) ? 'Yes' . PHP_EOL: 'No'.PHP_EOL;
