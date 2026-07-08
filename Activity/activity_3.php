<?php
/**FizzBuzz from 1 to 100 
 * (print "Fizz" for multiples of 3, 
 * "Buzz" for multiples of 5, "FizzBuzz" for both). */
echo '<br>';
//This is in while loop
$i = 1;
while ($i <= 100) {
    if ($i % 3 === 0 && $i % 5 === 0) {
        echo "{$i} : FizzBuzz" . '<br>';

    } elseif ($i % 3 === 0) {
        echo "{$i} : Fizz" . '<br>';
    } elseif ($i % 5 === 0) {
        echo "{$i} : Buzz" . '<br>';
    } else {
        echo "{$i} : Not Fizz or Buzz" . '<br>';
    }

    $i++;
}
echo '<br>';
//This is in for loop

for ($i = 1; $i <= 100; $i++) {
    if ($i % 3 === 0 && $i % 5 === 0) {
        echo "{$i} : FizzBuzz" . '<br>';

    } elseif ($i % 3 === 0) {
        echo "{$i} : Fizz" . '<br>';
    } elseif ($i % 5 === 0) {
        echo "{$i} : Buzz" . '<br>';
    } else {
        echo "{$i} : Not Fizz or Buzz" . '<br>';
    }
}

/**Reverse a string manually using a for loop
 *  (without using strrev()), 
 * then check your answer against the built-in function. */

$revstring = 'Kavinda';

$lengthString = strlen($revstring);

for ($i = 1; $i <= $lengthString; $i++) {
    echo $revstring[$lengthString - $i];
}

echo '<br>';

echo "Using built-in function : " . strrev($revstring);

