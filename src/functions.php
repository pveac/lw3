<?php

/**
 * @param list<array{name: string, price: float, quantity: int}> $cart
 */
function calculateTotal(array $cart): float
{
    $total = 0.0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    return $total;
}

function areAnagrams(string $a, string $b): bool
{
    $first = mb_str_split(str_replace(' ', '', mb_strtolower($a)));
    $second = mb_str_split(str_replace(' ', '', mb_strtolower($b)));

    sort($first);
    sort($second);

    return $first === $second;
}

/**
 * @param array<string, int> $arr
 * @return array<int, string>
 */
function flipArray(array $arr): array
{
    $result = [];
    foreach ($arr as $key => $value) {
        $result[$value] = $key;
    }

    return $result;
}
