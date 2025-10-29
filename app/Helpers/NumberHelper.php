<?php

namespace App\Helpers;

class NumberHelper
{
    /**
     * Convert a number to words (Indian numbering system)
     */
    public static function convertToWords($number)
    {
        $number = (int) $number;
        
        if ($number == 0) {
            return 'zero';
        }
        
        $ones = [
            '', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine',
            'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen',
            'seventeen', 'eighteen', 'nineteen'
        ];
        
        $tens = [
            '', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'
        ];
        
        if ($number < 20) {
            return $ones[$number];
        }
        
        if ($number < 100) {
            return $tens[(int)($number / 10)] . ($number % 10 ? ' ' . $ones[$number % 10] : '');
        }
        
        if ($number < 1000) {
            return $ones[(int)($number / 100)] . ' hundred' . ($number % 100 ? ' and ' . self::convertToWords($number % 100) : '');
        }
        
        if ($number < 100000) {
            return self::convertToWords((int)($number / 1000)) . ' thousand' . ($number % 1000 ? ' ' . self::convertToWords($number % 1000) : '');
        }
        
        if ($number < 10000000) {
            return self::convertToWords((int)($number / 100000)) . ' lakh' . ($number % 100000 ? ' ' . self::convertToWords($number % 100000) : '');
        }
        
        return self::convertToWords((int)($number / 10000000)) . ' crore' . ($number % 10000000 ? ' ' . self::convertToWords($number % 10000000) : '');
    }
}

