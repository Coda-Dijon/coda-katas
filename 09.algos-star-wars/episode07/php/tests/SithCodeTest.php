<?php

use Sith\SithCode;

describe('Episode 7: Le Code Sith', function () {
    it('detects palindrome codes', function () {
        expect(SithCode::isSithCode('radar'))->toBeTrue()
            ->and(SithCode::isSithCode('kayak'))->toBeTrue()
            ->and(SithCode::isSithCode('level'))->toBeTrue();
    });

    it('detects non-palindrome codes', function () {
        expect(SithCode::isSithCode('sith'))->toBeFalse()
            ->and(SithCode::isSithCode('empire'))->toBeFalse();
    });

    it('handles empty string', function () {
        expect(SithCode::isSithCode(''))->toBeTrue();
    });

    it('handles single character', function () {
        expect(SithCode::isSithCode('a'))->toBeTrue();
    });

    it('ignores spaces and case', function () {
        expect(SithCode::isSithCode('A man a plan a canal Panama'))->toBeTrue()
            ->and(SithCode::isSithCode('Race Car'))->toBeTrue();
    });
});
