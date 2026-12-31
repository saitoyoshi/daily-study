<?php

fscanf(STDIN,"%d",$n);
$a = [];
for ($i = 0; $i < $n; $i++) {
    $a[] = trim(fgets(STDIN));
}
$counts = array_count_values($a);
$r = $counts['Takahashi'];
if (is_null($r)) {
    echo '0' . PHP_EOL;
} else {
    echo  $r . PHP_EOL;

}
