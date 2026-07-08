<?php
/**Write a script that takes a person's name, birth year, and height in cm.
Calculate their age, convert height to feet/inches, and print a formatted sentence 
using string concatenation and interpolation.*/
$name = 'Kavinda';
$birth_year = 1999;
$height_cm = 185;

$currunt_year = date('Y');
$age = $currunt_year - $birth_year;

//height in feet
define("FEET_CM", 30.48); //1 feet = 30.48cm
$height_feet = $height_cm / FEET_CM;//feet=cm/30.48

//height in inches
define("INCHES_CM", 2.54);// 1 inches=2.54cm
$height_inches = $height_cm / INCHES_CM; //inches=cm/2.54

//String Concatinate
echo "Using string Concatenation: " . $name . " is " . $age . " years old. He is " . $height_cm . "cm tall. It is " . $height_feet
    . " in feets and " . $height_inches . " in inches." . '<br>';

echo "Using string Interpolation: {$name} is {$age} years old. He is {$height_cm}cm 
tall. It is {$height_feet} in feets and {$height_inches} in inches. \n";

/**Build a simple "receipt" generator: define prices for 3 items as
variables, calculate subtotal, apply an 8% tax 
(math + casting to round to 2 decimals), and echo a formatted bill.*/
echo '<br>' . '<br>';

$item1 = 1200;
$item2 = 800;
$item3 = 1350;

$subtotal = $item1 + $item2 + $item3;
$tax = round(($subtotal * 0.08), 2);
$grandtotal = $subtotal + $tax;

echo "<pre>";
echo "===================================" . '<br>';
echo "              Welcome             " . '<br>';
echo "===================================\n" . '<br>';
echo "item1         Rs: {$item1}.00" . '<br>';
echo "item2         Rs: {$item2}.00" . '<br>';
echo "item3         Rs: {$item3}.00" . '<br>';
echo "total Price   Rs: {$subtotal}.00" . '<br>';
echo "Tax(8%)       Rs: {$tax}.00" . '<br>';
echo "___________________________________" . '<br>';
echo "Grand Total     Rs: {$grandtotal}.00" . '<br>';
echo "===================================";
echo "</pre>";






