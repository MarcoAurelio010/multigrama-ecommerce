<?php

use Carbon\Carbon;

if (!function_exists('shortString')) {
    function shortString($string, $quantity = 78)
    {
        $string = strip_tags(urldecode($string));
        if (strlen($string) > $quantity) {
            $newString = substr(html_entity_decode($string), 0, $quantity) . '...';
        } else {
            $newString = html_entity_decode($string);
        }
        return htmlentities($newString);
    }
}
if (!function_exists('formatPrice')) {
    function formatPrice($price, $includeSymbol = true)
    {
        $number = number_format($price, 2, ',', '.');
        $priceFormated = ($includeSymbol ? 'R$ ' : '') . $number;
        return $priceFormated;
    }
}
if (!function_exists('parseNumber')) {
    function parseNumber($number)
    {
        $val = str_replace('.', '', $number);
        $val = str_replace(',', '.', $val);
        return floatval($val);
    }
}

if (!function_exists('parseDate')) {
    /** @param string|null $date */
    function parseDate($date)
    {
        if ($date === null) {
            return '';
        }
        return Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');
    }
}

if (!function_exists('formatDateWithoutTime')) {

    function formatDateWithoutTime($date)
    {
        if (blank($date)) {
            return '';
        }
        return Carbon::parse($date)->format('d/m/Y');
    }
}
if (!function_exists('formatHours')) {
    function formatHours($date)
    {
        return Carbon::parse($date)->format('H:i');
    }
}
if (!function_exists('calculateDeliveryForecast')) {
    function calculateDeliveryForecast($days, $date)
    {
        if (blank($days)) {
            return '';
        }
        return Carbon::parse($date)->addDays($days)->locale('pt-BR')->translatedFormat('d \d\e F');
        
    }
}
if (!function_exists('textJuros')) {
    function textJuros(bool $juros): string
    {
        return $juros ? 'Com juros' : 'Sem juros';
    }
}
if (!function_exists('determineJuros')) {
    function determineJuros(int $numParcelas): bool
    {
        return $numParcelas > config('pagseguro.min_installments_without_tax');
    }
}
