<?php
// 英小文字からなる文字列
// S が与えられます。ここで
// S の長さは
// 3 以上
// 100 以下です。

// S はある
// 1 文字を除いて全て同じ文字で構成されています。

// 他のどの文字とも異なる文字は前から何文字目でしょうか。
$s = trim(fgets(STDIN));
$a = str_split($s);
$count = array_count_values($a);
$uniqueChar = array_search(1, $count, true);
$pos = strpos($s, $uniqueChar);
$finalAns = $pos + 1;
echo $finalAns . PHP_EOL;
