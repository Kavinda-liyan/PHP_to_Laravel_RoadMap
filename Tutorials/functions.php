<?php declare(strict_types=1);
function Greeting()
{
    echo "Hello World!" . '<br>';
}

Greeting();

function sum(int $x, int|float $y): float
{
    return $x + $y;
}

echo sum(45, 7.1);
echo '<br>';

//Passing arguments by reference
function sum_numbers(int &$x, int $y)
{
    if ($x % 2 === 0) {
        $x += $x;
    }
    return $x + $y;
}

$x = 9;
$y = 20;
echo sum_numbers($x, $y);
var_dump($x, $y);

//Variadic Function

function sports(...$sport)
{
    foreach ($sport as $s) {
        echo $s . '<br>';
    }
}


sports("Cricket", "Football", "Basketball");
echo '<br>';
//Variable scope
#globle
$myName = 'Kavinda';

function greetMe(string &$myName)
{
    $myName = "Liyanaarachchi";
    echo "Hello {$myName} ! Have a nice day" . '<br>';
}

greetMe($myName);

#globle with globle keyword

$usName = "Arachilage";
function greetUs()
{
    global $usName;
    echo "Hello {$usName}.";
}

greetUs();

