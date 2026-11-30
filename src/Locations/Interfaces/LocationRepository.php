<?php

declare(strict_types=1);

namespace Unity\Locations\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\Interfaces\ValueLookup;

/**
 * Interface for Locations Repository
 *
 * @extends ValueLookup<Location>
 */
interface LocationRepository extends ValueLookup
{
    /**
     * Find a location by ID
     *
     * @param int $id The location ID
     * @return Location|null The location or null if not found
     */
    public function findById(int $id): ?Location;

    /**
     * Find the one location carrying a stored value
     *
     * Matches the value exactly under the given key of the location's
     * {@see \Unity\Core\Interfaces\KeyValueStoreInterface} store. Null
     * when no location matches, when more than one does, or when the value
     * is empty: a lookup by stored value must not guess.
     *
     * @param string $key   Stored value key
     * @param string $value Value to match exactly
     * @return Location|null
     * @throws \InvalidArgumentException When the key is not a valid stored value key.
     */
    public function findByValue(string $key, string $value): ?Location;

    /**
     * Find all locations
     *
     * @param array<string, mixed> $args Optional arguments for querying locations
     * @return array<int, Location> Array of Location objects
     */
    public function findAll(array $args = []): array;

    /**
     * Find locations by city
     *
     * @param string $city The city name to filter by
     * @return array<int, Location> Array of Location objects
     */
    public function findByCity(string $city): array;

    /**
     * Find locations by region
     *
     * @param string $region The region name to filter by
     * @return array<int, Location> Array of Location objects
     */
    public function findByRegion(string $region): array;

    /**
     * Save a location
     *
     * @param Location $location The location to save
     * @return bool Whether the save was successful
     */
    public function save(Location $location): bool;

    /**
     * Update a location
     *
     * @param Location $location The location to update
     * @return bool Whether the update was successful
     */
    public function update(Location $location): bool;

    /**
     * Delete a location
     *
     * @param int $id The ID of the location to delete
     * @return bool Whether the deletion was successful
     */
    public function delete(int $id): bool;
}
