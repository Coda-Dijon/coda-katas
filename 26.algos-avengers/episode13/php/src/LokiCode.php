<?php

namespace Avengers;

class LokiCode
{
    public static function isPalindrome(string $text): bool
    {
        return self::isPalindromeRec($text, 0, strlen($text) - 1);
    }

    private static function isPalindromeRec(string $text, int $left, int $right): bool
    {
        if ($left >= $right) {
            return true;
        }
        if (strtolower($text[$left]) !== strtolower($text[$right])) {
            return false;
        }
        return self::isPalindromeRec($text, $left + 1, $right - 1);
    }
}
