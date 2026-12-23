<?php

declare(strict_types=1);

namespace Unity\Members\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Member Repository Interface
 *
 * Reads and writes. Code that only looks members up should ask for a
 * {@see MemberLookup}, and code that searches or pages for a
 * {@see MemberFinder}. The arguments findAll() and count() take here are
 * WordPress's own, and are on their way out.
 */
interface MemberRepository extends MemberLookup
{
    /**
     * Find a member by ID
     *
     * @param int $id Member ID
     * @return Member|null
     */
    public function findById(int $id): ?Member;

    /**
     * Find a member by personal email address
     *
     * Looks up a member by their personal email ACF field. Email
     * addresses are expected to be unique across members; if more than
     * one match exists, the first is returned.
     *
     * @param string $email Email address to search for
     * @return Member|null The matching member, or null if none found
     */
    public function findByEmail(string $email): ?Member;

    /**
     * Find the one member carrying a stored value
     *
     * Matches the value exactly under the given key of the member's
     * {@see \Unity\Core\Interfaces\KeyValueStoreInterface} store. Null
     * when no member matches, when more than one does, or when the value is
     * empty: this is used to decide who somebody is, and must not guess.
     *
     * @param string $key   Stored value key
     * @param string $value Value to match exactly
     * @return Member|null
     * @throws \InvalidArgumentException When the key is not a valid stored value key.
     */
    public function findByValue(string $key, string $value): ?Member;

    /**
     * Find all members matching the given arguments
     *
     * @param array<string, mixed> $args Query arguments
     * @return array<int, Member> Array of Member objects
     */
    public function findAll(array $args = []): array;

    /**
     * Find all members flagged as telephone responders
     *
     * Returns every member whose telephone-responder flag is set. The
     * order is unspecified; callers that need a particular ordering
     * should sort the result themselves.
     *
     * @return array<int, Member> Array of Member objects
     */
    public function findTelephoneResponders(): array;

    /**
     * Get total count of members matching criteria
     *
     * @param array<string, mixed> $args Query arguments
     * @return int Total count
     */
    public function count(array $args = []): int;

    /**
     * Create a new member with just an anonymous name
     *
     * Inserts a fresh member record and returns the new ID. Other fields
     * are left at defaults and can be written in a follow-up save() call —
     * this mirrors the two-phase admin form flow, where a post is created
     * first and ACF fields are filled in on subsequent saves.
     *
     * @param string $anonymousName The anonymous name for the new member
     * @return int The new member ID, or 0 if creation failed
     */
    public function create(string $anonymousName): int;

    /**
     * Save a member
     *
     * @param Member $member
     * @return bool Success status
     */
    public function save(Member $member): bool;

    /**
     * Delete a member
     *
     * @param int $id Member ID
     * @return bool Success status
     */
    public function delete(int $id): bool;

    /**
     * Update a member
     *
     * @param Member $member The member to update
     * @return bool Whether the update was successful
     */
    public function update(Member $member): bool;
}
