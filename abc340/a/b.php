<?php

[$a,$b,$d] = array_map('intval',explode(' ', trim(fgets(STDIN))));
for ($i = $a; $i != $b;$i += $d) {
    echo $i. ' ';
}
echo $i . PHP_EOL;
