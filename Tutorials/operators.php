<?php
#Oparators
//Arithmatic Oparators
$val1 = 50;
$val2 = 2;

echo "{$val1} + {$val2} = " . ($val1 + $val2) . '<br>';
echo "{$val1} - {$val2} = " . ($val1 - $val2) . '<br>';
echo "{$val1} * {$val2} = " . ($val1 * $val2) . '<br>';
echo "{$val1} / {$val2} = " . ($val1 / $val2) . '<br>';
echo "{$val1} % {$val2} = " . ($val1 % $val2) . '<br>';
echo "{$val1} ** {$val2} = " . ($val1 ** $val2) . '<br>';

$val1 = 10;
$val2 = 0;
echo fdiv($val1, $val2) . '<br>';

$val1 = 10.2;
$val2 = 5.4;
echo fmod($val1, $val2) . '<br>';

//Assignment Oparators
echo "{$val1} += {$val2} = " . ($val1 += $val2) . '<br>';
echo "{$val1} -= {$val2} = " . ($val1 -= $val2) . '<br>';
echo "{$val1} *= {$val2} = " . ($val1 *= $val2) . '<br>';
echo "{$val1} /= {$val2} = " . ($val1 /= $val2) . '<br>';

//Comparison Operators
$A = 23;
$B = 24;
$C = '23';

var_dump($A == $C);
var_dump($A === $C);
var_dump($A != $C);
var_dump($A !== $C);
var_dump($A <> $B);
var_dump($A > $B);

$marks = 80;

if ($marks < 35) {
    echo "Fail";
} elseif ($marks < 55) {
    echo "C";
} elseif ($marks < 65) {
    echo "B-";
} elseif ($marks < 75) {
    echo "B+";
} elseif ($marks < 80) {
    echo "A-";
} else {
    echo "A+";
}

echo "\nLoops\n";