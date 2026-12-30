<?php

declare(strict_types=1);

namespace Unity\Members\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\Interfaces\ValueLookup;

/**
 * Looks members up, and cannot change them.
 *
 * The part of {@see MemberRepository} most code needs. Every member repository
 * is one, so take this wherever members are only read. For a search, a page or
 * a list of IDs, use {@see MemberFinder}.
 *
 * @extends ValueLookup<Member>
 */
interface MemberLookup extends ValueLookup
{
    /** Find a member by ID. */
    public function findById(int $id): ?Member;

    /**
     * Find a member by their personal email address.
     *
     * Addresses are expected to be unique; if two members share one, the first
     * found is returned.
     */
    public function findByEmail(string $email): ?Member;

    /**
     * Find the one member carrying a stored value.
     *
     * Null when none matches, when more than one does, or when the value is
     * empty: a lookup by stored value must not guess.
     *
     * @throws \InvalidArgumentException When the key is not a valid stored value key.
     */
    public function findByValue(string $key, string $value): ?Member;

    /**
     * Every published member.
     *
     * @return array<int, Member>
     */
    public function findAll(): array;

    /**
     * Every member who answers the telephone.
     *
     * @return array<int, Member>
     */
    public function findTelephoneResponders(): array;

    /** How many published members there are. */
    public function count(): int;
}
