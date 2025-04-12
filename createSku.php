<?php
function generateRandomString($length) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomString;
}

$file = fopen('random_strings.txt', 'w');

for ($i = 0; $i < 500; $i++) {
    $randomString = generateRandomString(9);
    fwrite($file, $randomString . PHP_EOL);
}

fclose($file);
echo '文件已生成：random_strings.txt';