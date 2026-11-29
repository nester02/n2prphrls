<?php
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function price(int $minor, string $currency = 'USD'): string
{
    $amount = number_format($minor / 100, 2, '.', ',');
    return $currency === 'UAH' ? $amount . ' ₴' : '$' . $amount;
}
