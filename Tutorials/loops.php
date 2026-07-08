<?php
#Loops 
//While
$i = 1;
while ($i < 6) {
    echo $i;
    $i++;
}

$colors = ["Red", "Green", "Blue", "Black", "White"];
foreach ($colors as $color) {
    echo $color . '<br>';
    var_dump($color);
}

$teachers = [
    [
        'name' => "Roys Fernando",
        'email' => "rfernando@gmail.com",
        'subjects' => [
            'Sinhala',
            'Buddhism'
        ]
    ],
    [
        'name' => "Anula Mendis",
        'email' => "anulamendis@gmail.com",
        'subjects' => [
            'Maths',
            'Combined Maths'
        ]
    ]
];

foreach ($teachers as $teacher) {
    echo "Name :" . $teacher['name'] . "<br>" . "Email :" . $teacher['email'] . '<br>';
}
