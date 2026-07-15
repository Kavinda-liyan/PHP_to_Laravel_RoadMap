<?php
$content = "Hi Kavinda Nice to meet you
Have you ever heard about Laravel Framework";
$file_name = __DIR__ . '/read.txt';
if (file_exists($file_name)) {


    file_put_contents($file_name, $content);
    clearstatcache();
    echo filesize($file_name);
} else {
    echo 'file not found';
}

if (file_exists($file_name)) {
    $file = fopen($file_name, "r");
} else {
    echo "File not found";
    return;
}

while (($line = fgets($file)) !== false) {
    clearstatcache();
    echo $line . '<br>';
    echo '<br>';
}
echo fgets($file);
fclose($file);

