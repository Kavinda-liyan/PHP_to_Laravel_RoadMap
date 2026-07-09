<?php
//Indexed Arrays
$alphebet=['E','B','F','D','A','C','G'];
echo "<br>";

sort($alphebet);
prePrintArray($alphebet,"Sorting Array ASCE order");

rsort($alphebet);
prePrintArray($alphebet,"Sorting Array DESC order");

//Assosiative Arrays
$kidGrades=['Kamal'=>75,'Namal'=>100,'Amal'=>25,'Sunimal'=>45];
asort($kidGrades);
prePrintArray($kidGrades,"Sorting Assosiative array in ascending Order according to value");

ksort($kidGrades);
prePrintArray($kidGrades,"Sorting Assosiative array in ascendig Order according to key");

arsort($kidGrades);
prePrintArray($kidGrades,"Sorting Assosiative array in descending Order according to value");

krsort($kidGrades);
prePrintArray($kidGrades,"Sorting Assosiative array in descending Order according to key");