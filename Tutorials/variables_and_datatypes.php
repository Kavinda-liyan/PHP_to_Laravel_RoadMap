<?php
echo '<h2>Print statement using echo</h2>';
echo "Hello, World!" . '<br>';
define("PI", 3.14);

echo "The radius of the circle is 5 and the area is " . (PI * 5 * 5) . '<br>';
echo "PHP Version: " . PHP_VERSION . '<br>';
echo "OS: " . PHP_OS . '<br>';

/* Data Types & Casting */
//Scaler Types

# Boolean
$completed = true;
echo "Type of {$completed} is: " . gettype($completed) . '<br>';
var_dump($completed);

#Integer
$age = 27;
echo "Type of {$age} is :" . gettype($age) . '<br>';
var_dump($age);

#Float
$price = 19.99;
echo "Type of {$price} is :" . gettype($price) . '<br>';
var_dump($price);

#String
$name = "Kavinda";
echo "Type of {$name} is :" . gettype($name) . '<br>';
var_dump($name);

function add($numb1, $numb2)
{
    var_dump($numb1, $numb2);
    echo '<br>';
    return $numb1 + $numb2;
}

echo "The sum of 1 and 5 is :" . add(1, 5) . '<br>';
echo "The sum of '2' and '3' is :" . add('2', '3') . '<br>';
//  echo "The sum of 'a' and '3' is :" . add('a', '3') . '<br>';

$uname = 'John';
echo 'Hello $uname\n';
echo '\tHow are you?\n' . '<br>';

echo "Hello $uname\n" . '<br>';

# String Functions 
$greeting = "Hello World";

// String Length
echo "Length of the String of '{$greeting}' is: " . strlen($greeting);
var_dump(strlen($greeting));

//String available words
echo "Number of the Words of '{$greeting} ' is: " . str_word_count($greeting) . '<br>';

//Contains
var_dump(str_contains("Hello Worlds", "Worlds"));

//toupper
echo strtoupper($greeting);
echo '<br>';
echo strtolower($greeting) . '<br>';

echo strtoupper($greeting[0]) . strtolower(substr($greeting, 1)) . '<br>';

echo strrev($greeting) . '<br>';
echo str_replace("Hello", "Hi", $greeting) . '<br>';
echo trim("  Sri Lanka  ") . '<br>';

echo '<br>';
$number1 = 35;
$floatNumber1 = (float) $number1;

echo "{$number1} is an " . gettype($number1) . '<br>';
echo "Now we are converting {$number1} into a float. now the number is " . $floatNumber1 . '<br>';
