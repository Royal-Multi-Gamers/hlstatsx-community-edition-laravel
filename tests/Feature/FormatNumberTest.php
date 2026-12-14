<?php

test('format_number follows the current locale', function () {
    app()->setLocale('fr');
    expect(format_number(17213))->toBe("17\u{202F}213")
        ->and(format_number(24.0912, 2))->toBe('24,09');

    app()->setLocale('en');
    expect(format_number(17213))->toBe('17,213')
        ->and(format_number('5682.5', 1))->toBe('5,682.5')
        ->and(format_number(null))->toBe('0');
});

test('format_duration gives a short localized play time', function () {
    app()->setLocale('fr');
    expect(format_duration(6933))->toBe('1 h 55 min')
        ->and(format_duration(3456000 + 7200))->toBe('40 j 2 h');

    app()->setLocale('en');
    expect(format_duration(0))->toBe('0s');
});
