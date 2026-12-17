<?php

require_once __DIR__ . '/vendor/autoload.php';

$cart = [
    ['name' => 'Phone', 'price' => 1000.0, 'quantity' => 2],
    ['name' => 'Case', 'price' => 50.0, 'quantity' => 1],
];
echo 'Сумма: ' . calculateTotal($cart) . PHP_EOL;

echo 'listen и silent: ' . (areAnagrams('listen', 'silent') ? 'да' : 'нет') . PHP_EOL;
echo 'листва и яблоко: ' . (areAnagrams('hello', 'world') ? 'да' : 'нет') . PHP_EOL;

$arr = ['a' => 1, 'b' => 2, 'c' => 3];
print_r(flipArray($arr));
