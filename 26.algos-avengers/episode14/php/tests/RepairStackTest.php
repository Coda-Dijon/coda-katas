<?php

use Avengers\RepairStack;

it('pops in reverse push order', function () {
    $stack = new RepairStack();

    $stack->push('Mark III');
    $stack->push('Mark IV');
    $stack->push('Mark V');

    expect($stack->pop())->toBe('Mark V')
        ->and($stack->pop())->toBe('Mark IV')
        ->and($stack->pop())->toBe('Mark III');
});

it('pop on empty stack returns null', function () {
    $stack = new RepairStack();

    expect($stack->pop())->toBeNull();
});

it('pop after emptying returns null', function () {
    $stack = new RepairStack();

    $stack->push('Mark III');
    $stack->pop();

    expect($stack->pop())->toBeNull();
});
