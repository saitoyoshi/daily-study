<?php

[$a,$b] = array_map('intval', explode(' ', trim(fgets(STDIN))));
if ($a === $b) {
    echo '-1' . PHP_EOL;exit;
}
echo (6-$a-$b) . PHP_EOL;
