<?php
echo '<br>';

//time()
$curruntTime = time();

$timeFromfivedays = $curruntTime + (5 * 24 * 60 * 60);

echo $curruntTime;
echo '<br>';
echo $timeFromfivedays;
echo '<br>';
//date()

$cyear = date('Y');
$cmonth_n = date('m');
$cmonth_t = date('M');
$cday_n = date('d');
$cday_t = date('D');

echo "Year : {$cyear}" . '<br>';
echo "Month in Number : {$cmonth_n}. Month in Text : {$cmonth_t}" . '<br>';

var_dump(date('Y-M-D h:iA'));

