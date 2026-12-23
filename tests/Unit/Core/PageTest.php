<?php

declare(strict_types=1);

use Unity\Core\Page;

covers(Page::class);

it('cuts a page out of a list held in full', function () {
    $records = ['a', 'b', 'c', 'd', 'e'];

    expect((new Page(1, 2))->of($records))->toBe(['a', 'b'])
        ->and((new Page(3, 2))->of($records))->toBe(['e'])
        ->and((new Page(4, 2))->of($records))->toBe([])
        // Whatever array_filter() left the keys as.
        ->and((new Page(1, 2))->of([4 => 'x', 9 => 'y', 11 => 'z']))->toBe(['x', 'y']);
});

it('refuses a page that cannot exist', function (int $number, int $size) {
    expect(fn () => new Page($number, $size))->toThrow(InvalidArgumentException::class);
})->with([[0, 10], [-1, 10], [1, 0], [1, -1]]);
