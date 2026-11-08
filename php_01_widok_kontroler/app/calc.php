<?php
require_once dirname(__FILE__) . '/../config.php';


$messages = [];

$amount = $_REQUEST['amount'] ?? null;
$years  = $_REQUEST['years'] ?? null;
$rate   = $_REQUEST['rate'] ?? null;

if (!isset($amount, $years, $rate)) {
    $messages[] = 'Błędne wywołanie aplikacji. Brak wymaganych danych.';
}

if ($amount === '') {
    $messages[] = 'Nie podano kwoty kredytu.';
}
if ($years === '') {
    $messages[] = 'Nie podano liczby lat.';
}
if ($rate === '') {
    $messages[] = 'Nie podano oprocentowania.';
}

if (empty($messages)) {
    if (!is_numeric($amount) || $amount <= 0) {
        $messages[] = 'Kwota kredytu musi być liczbą większą od zera.';
    }
    if (!is_numeric($years) || $years <= 0) {
        $messages[] = 'Liczba lat musi być liczbą całkowitą większą od zera.';
    }
    if (!is_numeric($rate) || $rate < 0) {
        $messages[] = 'Oprocentowanie musi być liczbą nieujemną.';
    }
}

if (empty($messages)) {
    $amount = floatval($amount);
    $years  = intval($years);
    $rate   = floatval($rate);

    $months = $years * 12;

    $monthlyCapital = $amount / $months;
    $monthlyInterest = ($amount * ($rate / 100)) / 12;

    $result = round($monthlyCapital + $monthlyInterest, 2);
}

include 'calc_view.php';