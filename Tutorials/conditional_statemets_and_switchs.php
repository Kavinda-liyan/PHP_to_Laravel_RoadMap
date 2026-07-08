<?php
$days = "Friday";

switch ($days) {
    case "Monday":
        echo "Good Morning ! {$days} is the best day to start work";
        break;
    case "Tuesday":
        echo "Common {$days} is the second day. you have to work more three days";
        break;
    case "Wednsday":
        echo "Hurry up it's {$days}. Only two days left!";
        break;
    case "Thursday":
        echo "Hooray ! one more day left.";
        break;
    case "Friday":
        echo "Finally it's {$days}. You done it";
        break;
    default:
        echo "It's {$days}. Go enjoy your weekend!";
}
echo '<br>';

$grade = 'B+';
switch ($grade) {
    case 'A+':
    case 'A':
        echo "First Class";
        break;
    case 'A-':
    case 'B+':
        echo "Second Upper Class";
        break;
    case 'B-':
        echo "Second Lower Class";
        break;
    case 'C+':
    case 'C':
    case 'C-':
        echo "General Pass";
        break;
    default:
        echo "Faild";
}

$FinalGrades = match ($grade) {
    'A+', 'A' => "First Class",
    'A-', 'B+' => "Second Upper Class",
    'B', 'B-' => "Second Lower Class",
    'C+', 'C', 'C-' => "General Pass",
    default => "Faild"

};

echo $FinalGrades;