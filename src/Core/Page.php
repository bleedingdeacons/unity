<?php

declare(strict_types=1);

namespace Unity\Core;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use InvalidArgumentException;

/**
 * Which page of a list to answer with. Pages are numbered from one.
 *
 * A query without a page asks for everything.
 */
final readonly class Page
{
    /** @throws InvalidArgumentException When either is less than one */
    public function __construct(public int $number, public int $size)
    {
        if ($number < 1 || $size < 1) {
            throw new InvalidArgumentException("There is no page {$number} of {$size} records.");
        }
    }

    /**
     * This page of a list already held in full.
     *
     * @template T
     * @param array<int, T> $records
     * @return array<int, T>
     */
    public function of(array $records): array
    {
        return array_slice(array_values($records), ($this->number - 1) * $this->size, $this->size);
    }
}
