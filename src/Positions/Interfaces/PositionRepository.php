<?php

declare(strict_types=1);

namespace Unity\Positions\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\Interfaces\ValueLookup;

/**
 * Interface for Position Repository
 *
 * @extends ValueLookup<Position>
 */
interface PositionRepository extends ValueLookup
{
    /**
     * Find a position by ID
     *
     * @param int $id The position ID
     * @return Position|null The position or null if not found
     */
    public function findById(int $id): ?Position;

    /**
     * Find the one position carrying a stored value
     *
     * Matches the value exactly under the given key of the position's
     * {@see \Unity\Core\Interfaces\KeyValueStoreInterface} store. Null
     * when no position matches, when more than one does, or when the value
     * is empty: a lookup by stored value must not guess.
     *
     * @param string $key   Stored value key
     * @param string $value Value to match exactly
     * @return Position|null
     * @throws \InvalidArgumentException When the key is not a valid stored value key.
     */
    public function findByValue(string $key, string $value): ?Position;

    /**
     * Find all positions
     *
     * @param array<string, mixed> $args Optional arguments for querying positions
     * @return array<int, Position> Array of Position objects
     */
    public function findAll(array $args = []): array;

    /**
     * Get total count of positions matching criteria
     *
     * @param array<string, mixed> $args Query arguments
     * @return int Total count
     */
    public function count(array $args = []): int;

    /**
     * Save a position
     *
     * @param Position $position The position to save
     * @return bool Whether the save was successful
     */
    public function save(Position $position): bool;

    /**
     * Update a position
     *
     * @param Position $position The position to update
     * @return bool Whether the update was successful
     */
    public function update(Position $position): bool;

    /**
     * Delete a position
     *
     * @param int $id The ID of the position to delete
     * @return bool Whether the deletion was successful
     */
    public function delete(int $id): bool;
}
