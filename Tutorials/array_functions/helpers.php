<?php
function prePrintArray(array $Arrvalue, string $description)
{
    echo $description . " :";
    echo '<pre>';
    print_r($Arrvalue);
    echo '</pre>';
    echo '<br>';
}

