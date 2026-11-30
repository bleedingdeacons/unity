<?php

declare(strict_types=1);

namespace Unity\Testing\Doubles;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\StoredValueKey;

/**
 * The {@see \Unity\Core\Interfaces\KeyValueStoreInterface} half of a stub.
 *
 * Every model stub here carries a store, and they must all answer it the same
 * way the real models do: keys checked by {@see StoredValueKey}, case kept,
 * listed sorted by key. Written once so the stubs cannot drift apart.
 *
 * The values live in an array on the stub, seeded through each stub's
 * `extendedValues:` constructor argument. Unlike a real model's, they belong
 * to this one object: a second stub built for the same id does not see them.
 */
trait KeepsExtendedValues
{
    /** @var array<string, string> */
    private array $unityExtendedValues = [];

    public function getUnityExtendedValue(string $key): ?string
    {
        StoredValueKey::assertValid($key);

        return $this->unityExtendedValues[$key] ?? null;
    }

    public function setUnityExtendedValue(string $key, string $value): void
    {
        StoredValueKey::assertValid($key);

        $this->unityExtendedValues[$key] = $value;
    }

    public function deleteUnityExtendedValue(string $key): void
    {
        StoredValueKey::assertValid($key);

        unset($this->unityExtendedValues[$key]);
    }

    /** @return array<string, string> */
    public function allUnityExtendedValues(): array
    {
        $values = $this->unityExtendedValues;
        ksort($values, SORT_STRING);

        return $values;
    }

    /**
     * Seed the store from a constructor argument, refusing any bad key.
     *
     * @param array<string, string> $values
     */
    private function seedExtendedValues(array $values): void
    {
        foreach ($values as $key => $value) {
            $this->setUnityExtendedValue((string) $key, $value);
        }
    }
}
