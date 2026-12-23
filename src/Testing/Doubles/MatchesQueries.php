<?php

declare(strict_types=1);

namespace Unity\Testing\Doubles;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\Page;

/**
 * The conditions every in-memory finder shares.
 */
trait MatchesQueries
{
    /** @param array<int, int>|null $ids */
    private static function hasId(?array $ids, int $id): bool
    {
        return $ids === null || in_array($id, $ids, true);
    }

    private static function mentions(string $search, string ...$texts): bool
    {
        return $search === '' || stripos(implode(' ', $texts), $search) !== false;
    }

    /**
     * @template T
     * @param array<int, T> $records
     * @return array<int, T>
     */
    private static function pageOf(?Page $page, array $records): array
    {
        return $page === null ? array_values($records) : $page->of($records);
    }
}
