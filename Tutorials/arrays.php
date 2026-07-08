<?php
#Arrays

//Indexed Arrays
$sports_arr = ['Cricket', 'Football', 'Vollyball', 'Basketball', 'Netball'];
$cars_arr = array('Nissan GTR', 'Ford Mustang', 'Lambogini urus');


print_r($cars_arr);
echo '<pre>';
print_r($sports_arr);
echo '</pre>';

var_dump($cars_arr);

//Assosiative Arrays
$programmingLanguages = [
    'java' => 'Java',
    'python' => 'Python',
    'php' => 'PHP',
    'javascript' => 'JavaScript'
];

echo $programmingLanguages['php'];

//Complex one
$famousCars = [
    'gtr35' => [
        'model' => 'Nissan GT-R35',
        'Brand' => 'Nissan',
        'Creator' => 'Kazutoshi Mizuno',
        'Country' => 'Japan'

    ],
    'raptorf150' => [
        'model' => 'Ford Raptor F-150',
        'Brand' => 'Ford',
        'Creator' => 'Jamal Hameedi',
        'Country' => 'United States of America'
    ],
    'urus' => [
        'model' => 'Lamborghini Urus',
        'Brand' => 'Lamborghini',
        'Creator' => 'Mitja Borkert',
        'Country' => 'Italy'
    ]
];

echo '<pre>';
print_r($famousCars);
echo '</pre>';
echo $famousCars['gtr35']['model'] . " is a beast that is creation of "
    . $famousCars['gtr35']['Brand'] . " Company."
    . $famousCars['gtr35']['Creator'] . " is the desginer of the " . $famousCars['gtr35']['model'] . "."
    . $famousCars['gtr35']['model'] . " is proud product of " . $famousCars['gtr35']['Country'] . ".";

echo '<br>';