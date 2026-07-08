<?php
/**Grade calculator: take a numeric score and output a letter grade 
 using if/elseif, then rewrite the same logic using match.
 */

$score = 78;
// if/elseif
if ($score >= 75) {
    echo "A";
} elseif ($score >= 50) {
    echo "B";
} elseif ($score >= 35) {
    echo "C";
} else {
    echo "F";
}

echo '<br>';

//match
$finalgrades = match (true) {
    $score < 35 => "F",
    $score < 50 => "C",
    $score < 75 => "B",
    default => "A"
};

echo $finalgrades;

echo '<br>';

/**Build a simple traffic light simulator: 
 * given a color string ("red", "yellow", "green"), 
 * use switch to print what action a driver should take. */
$traffic_light_color = 'green';

switch ($traffic_light_color) {
    case 'red':
        echo "Stop ! wait until the light turns green";
        break;
    case 'yellow':
        echo "Caution ! Stop, the light is about to turn red";
        break;
    case 'green':
        echo "Go ! you may proceed.";
        break;
}