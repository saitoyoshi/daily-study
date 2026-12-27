<?php

// 英大文字・英小文字からなる空でない文字列
// S が与えられます。以下の条件が満たされているか判定してください。

// S の先頭の文字は大文字であり、それ以外の文字はすべて小文字である。
// ctype_lower,ctype_upper
$s = trim(fgets(STDIN));
$firstletterIsUpper = ctype_upper($s[0]);
if (!$firstletterIsUpper) {
    echo 'No' . PHP_EOL;
    exit;
}
$len = strlen($s);
for ($i = 1; $i < $len; $i++) {
    if (!ctype_lower($s[$i])) {
        echo 'No' . PHP_EOL;
        exit;
    }
}
echo 'Yes' . PHP_EOL;
