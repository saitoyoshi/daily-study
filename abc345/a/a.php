<?php

// 文字列
// S が双方向矢印型の文字列であるとは、 ある正整数
// k が存在して、
// S が
// 1 個の < 、
// k 個の = 、
// 1 個の > をこの順に連結した長さ
// (k+2) の文字列で
$s = trim(fgets(STDIN));
$cnt = 0;
if (!($s[0] === '<')) {
    echo 'No' .PHP_EOL;
    exit;
}
for ($i = 1; $i < strlen($s)-1; $i++) {
    if ($s[$i] === '=') {
        $cnt++;
    } else {
        echo 'No' .PHP_EOL;
        exit;
    }
}
if ($cnt < 1) {
    echo 'No' . PHP_EOL;
    exit;
}
if ($s[strlen($s)-1] === '>') {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}
