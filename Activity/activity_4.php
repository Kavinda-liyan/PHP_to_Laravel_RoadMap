<?php
/**Create an array of 10 student names and scores (associative array).
 *  Loop through and print "Name: Score", then find and print the highest scorer.
 */
echo '<br>';

$studentArray = [
    [
        'name' => 'Kavinda',
        'scores' => 48
    ],
    [
        'name' => 'Anura',
        'scores' => 72
    ],
    [
        'name' => 'Amal',
        'scores' => 52
    ],
    [
        'name' => 'Asela',
        'scores' => 46
    ],
    [
        'name' => 'Nilmini',
        'scores' => 95
    ],
    [
        'name' => 'Sadali',
        'scores' => 70
    ],
    [
        'name' => 'Hansi',
        'scores' => 18
    ],
    [
        'name' => 'Sanduni',
        'scores' => 24
    ],
    [
        'name' => 'Rukmal',
        'scores' => 66
    ],
    [
        'name' => 'Nirmal',
        'scores' => 84
    ]
];
$highscore = 0;
$highscorer = '';

foreach ($studentArray as $student) {
    echo "{$student['name']} : {$student['scores']}" . '<br>';

    if ($student['scores'] > $highscore) {
        $highscore = $student['scores'];
        $highscorer = $student['name'];
    }
}

echo "{$highscorer} : {$highscore} (High Score)";

/**
 * Build a simple "shopping cart": 
 * array of items with name/price/qty, calculate total cost using foreach.
 */

$shoppingcartArray = [
    [
        'name' => 'Soundcore earbuds',
        'price' => 6500,
        'qty' => 2
    ],
    [
        'name' => 'Fantech Thor X9 Mouse',
        'price' => 12500,
        'qty' => 1
    ],
    [
        'name' => 'MKA-7C Keybord',
        'price' => 23500,
        'qty' => 1
    ],
    [
        'name' => 'Ugreen type-C cable',
        'price' => 1200,
        'qty' => 4
    ]
];
echo '<br>';
$grandtotal = 0;
echo '<pre>';
foreach ($shoppingcartArray as $cartlist) {

    echo "Name: {$cartlist['name']}  |   Price: Rs.{$cartlist['price']}.00    |    Qty: {$cartlist['qty']}  |   "
        . "Sub Total: Rs. " . ($cartlist['price'] * $cartlist['qty']) . ".00" . '<br>';

    $grandtotal = $grandtotal + $cartlist['price'] * $cartlist['qty'];

}
echo "Grand Total is Rs.{$grandtotal}.00";

echo '</pre>';