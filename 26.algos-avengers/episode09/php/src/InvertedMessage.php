<?php

namespace Avengers;

class InvertedMessage
{
    /**
     * Inverse le message, directement dans la chaîne reçue
     *
     * @param string $message passée par référence (&) : la fonction modifie la chaîne de l'appelant
     */
    public static function reverseMessage(string &$message): void
    {
        $start = 0;
        $end = strlen($message) - 1;
        while ($start < $end) {
            $tmp = $message[$start];
            $message[$start] = $message[$end];
            $message[$end] = $tmp;
            $start++;
            $end--;
        }
    }
}
