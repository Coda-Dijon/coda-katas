<?php

namespace Sith;

class SithCode
{
    public static function isSithCode(string $code): bool
    {
        $cleaned = preg_replace('/[^a-z0-9]/', '', strtolower($code));

        return self::isPalindromeRecursive($cleaned);
    }

    private static function isPalindromeRecursive(string $str): bool
    {
        if (strlen($str) <= 1) {
            return true;
        }

        return $str[0] === $str[-1]
            ? self::isPalindromeRecursive(substr($str, 1, -1))
            : false;
    }
}
