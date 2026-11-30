<?php

declare(strict_types=1);

namespace Unity\Testing\Doubles;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\Interfaces\KeyValueStoreInterface;
use Unity\Core\StoredValueKey;

/**
 * {@see \Unity\Core\Interfaces\ValueLookup::findByValue()} for the in-memory
 * repositories, answered as the real ones answer it: the key checked, an exact
 * match, and null for none, for more than one, or for an empty value.
 */
final class ExtendedValueMatch
{
    private function __construct()
    {
    }

    /**
     * @template T of KeyValueStoreInterface
     * @param iterable<T> $models
     * @return T|null
     */
    public static function one(iterable $models, string $key, string $value): ?KeyValueStoreInterface
    {
        StoredValueKey::assertValid($key);

        if ($value === '') {
            return null;
        }

        $found = [];

        foreach ($models as $model) {
            if ($model->getUnityExtendedValue($key) === $value) {
                $found[] = $model;
            }
        }

        return count($found) === 1 ? $found[0] : null;
    }
}
