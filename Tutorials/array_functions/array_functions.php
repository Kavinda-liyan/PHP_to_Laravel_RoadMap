<?php
include 'helpers.php';
$itemsArr = ['Chocolet Busicuts' => 3, 'Maari Busicuts' => 2, 'Creamcracker biscuts' => 4, 'Wefers' => 5];
$numbArr = [20, 40, 60, 80, 100, 120, 140, 160, 180, 200];

$Arr1 = [1, 2, 3, 4];
$Arr2 = ['apple', 'mango', 'pineapple', 'guava'];

prePrintArray(array_chunk($itemsArr, 2, true), "Items Brake into 2 items Array");

prePrintArray(array_chunk($numbArr, 4, true), "Number Array Brake into 4 items Arrays");

prePrintArray(array_combine($Arr2, $Arr1), "Combine Two Arrays");

$numbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

function evenfilter($number)
{
    return $number % 2 === 0;
}

$evenNumbers = array_filter($numbers, fn($number) => $number % 2 === 0);
$evenNumbers = array_values($evenNumbers);
$oddNumbers = array_values(array_filter($numbers, fn($number) => $number % 2 !== 0));
prePrintArray($evenNumbers, "");
prePrintArray(array_filter($numbers, "evenfilter"), "");
prePrintArray($oddNumbers, "");

$fruits = [
    [
        'name' => 'Apple',
        'isTropical' => false
    ],
    [
        'name' => 'Pineapple',
        'isTropical' => true
    ],
    [
        'name' => 'Mango',
        'isTropical' => true
    ],
    [
        'name' => 'Strawberry',
        'isTropical' => false
    ],
    [
        'name' => 'Kiwi',
        'isTropical' => false
    ],
    [
        'name' => 'Rambutan',
        'isTropical' => True
    ],
    [
        'name' => 'King Coconut',
        'isTropical' => true
    ],
];

$filterTropical = array_filter($fruits, fn($fruit, $key) => ($fruit['isTropical'] == true), ARRAY_FILTER_USE_BOTH);
$filterNotTropical = array_filter($fruits, fn($fruit) => ($fruit['isTropical'] == false));
$filterTropical = array_values($filterTropical);

prePrintArray($filterTropical, "");
prePrintArray($filterNotTropical, "");

function multiply($val)
{
    return $val * 2;
}

$multiplyEven = array_map("multiply", $oddNumbers, $evenNumbers);
print_r($multiplyEven);

$junkFoods = ["Kottu", "Burger", "vadai"];
$sweets = ["Sinimurukku", "Bombaymotai", "Saruwath drink"];

$allfoods = array_merge($junkFoods, $sweets);
prePrintArray($allfoods, "");

$marks = [48, 85, 63, 72, 70, 93];
$totalMarks = array_reduce($marks, function ($total, $mark) {
    return $total + $mark;
}, 0);

echo $totalMarks;