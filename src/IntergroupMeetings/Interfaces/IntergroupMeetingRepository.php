<?php

declare(strict_types=1);

namespace Unity\IntergroupMeetings\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\Interfaces\ValueLookup;

/**
 * Intergroup Meeting Repository Interface
 *
 * @extends ValueLookup<IntergroupMeeting>
 */
interface IntergroupMeetingRepository extends ValueLookup
{
    /**
     * Find an intergroup meeting by ID
     *
     * @param int $id Intergroup Meeting ID
     * @return IntergroupMeeting|null
     */
    public function findById(int $id): ?IntergroupMeeting;

    /**
     * Find the one intergroup meeting carrying a stored value
     *
     * Matches the value exactly under the given key of the intergroup meeting's
     * {@see \Unity\Core\Interfaces\KeyValueStoreInterface} store. Null
     * when no intergroup meeting matches, when more than one does, or when the value
     * is empty: a lookup by stored value must not guess.
     *
     * @param string $key   Stored value key
     * @param string $value Value to match exactly
     * @return IntergroupMeeting|null
     * @throws \InvalidArgumentException When the key is not a valid stored value key.
     */
    public function findByValue(string $key, string $value): ?IntergroupMeeting;

    /**
     * Find all intergroup meetings matching the given arguments
     *
     * @param array<string, mixed> $args Query arguments
     * @return array<IntergroupMeeting>
     */
    public function findAll(array $args = []): array;

    /**
     * Get total count of intergroup meetings matching criteria
     *
     * @param array<string, mixed> $args Query arguments
     * @return int Total count
     */
    public function count(array $args = []): int;

    /**
     * Save an intergroup meeting
     *
     * @param IntergroupMeeting $intergroupMeeting
     * @return bool Success status
     */
    public function save(IntergroupMeeting $intergroupMeeting): bool;

    /**
     * Delete an intergroup meeting
     *
     * @param int $id Intergroup Meeting ID
     * @return bool Success status
     */
    public function delete(int $id): bool;
}
