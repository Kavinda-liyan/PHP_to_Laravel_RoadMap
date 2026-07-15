<?php
// undefinedFunction();
// echo "Hi";
error_reporting(E_ALL & ~E_WARNING);

$file = fopen("test.txt", "r");


//Exception handling

function checkNum(int $number)
{
    if ($number <= 0) {
        throw new Exception("Value must be 1 or below");
    }
    return true;
}

try {
    echo checkNum(0);
} catch (Exception $e) {
    echo "Error :" . $e->getMessage();
}
//try catch blcok

$number1 = 10;
$number2 = 0;
function checkZero(int $number)
{
    if ($number === 0) {
        throw new Exception("Number can not be a \"0\"");
    }
    return true;
}

function devition(int $numb1, int $numb2)
{
    checkZero($numb2);
    return $numb1 / $numb2;
}

try {
    $result = devition($number1, $number2);
    echo "the answer of {$number1}/{$number2} is :" . " " . $result;
} catch (Exception $e) {
    echo 'Message: ' .$e->getCode(). $e->getMessage();
}