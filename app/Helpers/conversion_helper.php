<?php

// app/Helpers/conversion_helper.php

if (!function_exists('number_to_words')) {
    function number_to_words($number) {
        // Anda bisa menggunakan library atau menulis algoritma sendiri untuk konversi angka ke kata
        // Berikut contoh sederhana konversi angka ke kata untuk angka kecil
        $number_in_words = '';
        // Logika konversi angka ke kata
        return $number_in_words;
    }
}

if (!function_exists('date_to_words')) {
    function date_to_words($date) {
        $timestamp = strtotime($date);
        $day = date('j', $timestamp);
        $month = date('n', $timestamp);
        $year = date('Y', $timestamp);

        $day_in_words = ''; // Implementasikan konversi hari ke kata-kata
        $month_in_words = ''; // Implementasikan konversi bulan ke kata-kata
        $year_in_words = number_to_words($year); // Gunakan fungsi yang sudah ada untuk konversi tahun

        return [
            'day' => $day_in_words,
            'month' => $month_in_words,
            'year' => $year_in_words,
        ];
    }
}
