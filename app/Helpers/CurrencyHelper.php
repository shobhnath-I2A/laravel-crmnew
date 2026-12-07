<?php

use Carbon\Carbon;

function numberToIndianWords($number): string
{
    $decimal = round($number - ($no = floor($number)), 2) * 100;
    $hundred = null;
    $digits_length = strlen((string) $no);
    $i = 0;
    $str = [];

    $words = [
        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
        6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
        11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
        15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
        19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty',
        50 => 'Fifty', 60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
    ];

    $digits = ['', 'Hundred', 'Thousand', 'Lakh', 'Crore'];

    while ($i < $digits_length) {
        $divider = ($i == 2) ? 10 : 100;
        $number_chunk = floor($no % $divider);
        $no = floor($no / $divider);
        $i += ($divider == 10) ? 1 : 2;

        if ($number_chunk) {
            $plural = (($counter = count($str)) && $number_chunk > 9) ? '' : null;
            $hundred = ($counter == 1 && $str[0]) ? 'And ' : null;
            $str[] = ($number_chunk < 21)
                ? $words[$number_chunk] . ' ' . $digits[$counter] . $plural . ' ' . $hundred
                : $words[floor($number_chunk / 10) * 10] . ' ' . $words[$number_chunk % 10] . ' ' . $digits[$counter] . $plural . ' ' . $hundred;
        } else {
            $str[] = null;
        }
    }

    $rupees = implode('', array_reverse($str));
    $paise = ($decimal > 0)
        ? ' And ' . ($words[(int) ($decimal / 10) * 10] . ' ' . $words[(int) $decimal % 10]) . ' Paise'
        : '';

    $result = trim(preg_replace('/\s+/', ' ', $rupees . ' Rupees' . $paise . ' Only'));

    return ucwords(strtolower($result));
}
