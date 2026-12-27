<?php

fscanf(STDIN,"%d %d %d",$a,$b,$d);
echo implode(' ', range($a,$b,$d)) . PHP_EOL;
