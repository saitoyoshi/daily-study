<?php

function isOK($x,$y,$z) {
    if (($x > $y) && ($x > $z) && ($y < $z)) {
        return true;
    } else if (($x < $y) && ($x < $z) && ($z < $y)) {
        return true;
    }
    return false;

}
fscanf(STDIN,"%d %d %d %d",$n,$x,$y,$z);
if (isOK($x,$y,$z)) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}
