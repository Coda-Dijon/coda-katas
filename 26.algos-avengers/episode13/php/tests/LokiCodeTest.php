<?php

use Avengers\LokiCode;

it('recognizes a palindrome', function () {
    expect(LokiCode::isPalindrome('radar'))->toBeTrue();
});

it('rejects a non palindrome', function () {
    expect(LokiCode::isPalindrome('thor'))->toBeFalse();
});

it('ignores case', function () {
    expect(LokiCode::isPalindrome('Kayak'))->toBeTrue();
});

it('handles empty string', function () {
    expect(LokiCode::isPalindrome(''))->toBeTrue();
});

it('handles single character', function () {
    expect(LokiCode::isPalindrome('a'))->toBeTrue();
});
