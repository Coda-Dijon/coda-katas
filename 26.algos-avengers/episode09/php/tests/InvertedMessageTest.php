<?php

use Avengers\InvertedMessage;

it('reverses even length message', function () {
    $message = 'ikol';
    InvertedMessage::reverseMessage($message);
    expect($message)->toBe('loki');
});

it('reverses odd length message', function () {
    $message = 'toorg';
    InvertedMessage::reverseMessage($message);
    expect($message)->toBe('groot');
});

it('handles single character', function () {
    $message = 'a';
    InvertedMessage::reverseMessage($message);
    expect($message)->toBe('a');
});

it('handles empty string', function () {
    $message = '';
    InvertedMessage::reverseMessage($message);
    expect($message)->toBe('');
});
