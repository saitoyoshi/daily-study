<?php

// 英小文字と . のみからなる文字列
// S が与えられます。
// S を . で分割したときの末尾の文字列を出力してください。
// すなわち、. を含まない
// S の接尾辞のうち最長のものを出力してください。
$s = trim(fgets(STDIN));
// var_dump(explode('.',$s));
$arr = explode('.', $s);
echo $arr[count($arr)-1] . PHP_EOL;
