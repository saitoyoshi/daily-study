<?php
[$n,$l,$r] = array_map('intval', explode(' ',trim(fgets(STDIN))));
$a = range(1,$n);
$len = $r - $l + 1;
$sliced = array_slice($a,$l-1,$len);
$rev = array_reverse($sliced);
array_splice($a,$l-1,$len,$rev);
echo implode(' ', $a) . PHP_EOL;
