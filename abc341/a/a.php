<?php

// 正整数
// N が与えられるので、
// N 個の 0 と
// N+1 個の 1 からなる、0 と 1 が交互に並んだ文字列を出力してください。
$N = (int)trim(fgets(STDIN));
echo '1';
for ($i = 0; $i < $N; $i++) {
    echo '01';
}
echo PHP_EOL;
