<?php
$alphebet=['E','B','F','D','A','C','G'];
echo "<br>";

sort($alphebet);
prePrintArray($alphebet,"Sorting Array ASCE order");

rsort($alphebet);
prePrintArray($alphebet,"Sorting Array DESC order");

