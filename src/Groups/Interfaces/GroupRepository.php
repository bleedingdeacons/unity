<?php

declare(strict_types=1);

namespace Unity\Groups\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\Interfaces\ValueLookup;

/**
 * Interface for Group Repository
 *
 * @extends ValueLookup<Group>
 */
interface GroupRepository extends ValueLookup
{
    /**
     * Find a group by ID
     *
     * @param int $id The group ID
     * @return Group|null The group or null if not found
     */
    public function findById(int $id): ?Group;

    /**
     * Find the one group carrying a stored value
     *
     * Matches the value exactly under the given key of the group's
     * {@see \Unity\Core\Interfaces\KeyValueStoreInterface} store. Null
     * when no group matches, when more than one does, or when the value
     * is empty: a lookup by stored value must not guess.
     *
     * @param string $key   Stored value key
     * @param string $value Value to match exactly
     * @return Group|null
     * @throws \InvalidArgumentException When the key is not a valid stored value key.
     */
    public function findByValue(string $key, string $value): ?Group;

    /**
     * Find all groups
     *
     * @param array<string, mixed> $args Optional arguments for querying groups
     * @return array<int, Group> Array of Group objects
     */
    public function findAll(array $args = []): array;

    /**
     * Count groups matching the given arguments
     *
     * @param array<string, mixed> $args Optional arguments for filtering groups
     * @return int The number of matching groups
     */
    public function count(array $args = []): int;

    /**
     * Save a group
     *
     * @param Group $group The group to save
     * @return bool Whether the save was successful
     */
    public function save(Group $group): bool;

    /**
     * Update a group
     *
     * @param Group $group The group to update
     * @return bool Whether the update was successful
     */
    public function update(Group $group): bool;

    /**
     * Delete a group
     *
     * @param int $id The ID of the group to delete
     * @return bool Whether the deletion was successful
     */
    public function delete(int $id): bool;
}
