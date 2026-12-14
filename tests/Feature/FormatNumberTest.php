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
