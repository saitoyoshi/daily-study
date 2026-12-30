<?php

$n = (int)trim(fgets(STDIN));
for ($i = 1; $i <= $n; $i++) {
     if ($i % 3 === 0) {
        echo 'x';
     } else {
        echo 'o';
     }
}
echo PHP_EOL;
