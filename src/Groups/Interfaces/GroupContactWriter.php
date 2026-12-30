<?php

declare(strict_types=1);

namespace Unity\Groups\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use InvalidArgumentException;
use Unity\Contacts\Interfaces\Contact;

/**
 * Writes how a group is reached, and touches nothing else about it.
 *
 * Newer than the repositories, so check with has() before asking a container
 * for it.
 */
interface GroupContactWriter
{
    /** The most contacts a group can have. */
    public const MAX_CONTACTS = 3;

    /**
     * Set the group's own email address. Empty clears it.
     *
     * @return bool False when there is no such group.
     */
    public function saveEmail(int $groupId, string $email): bool;

    /**
     * Replace all of a group's contacts. None clears them.
     *
     * @param array<int, Contact> $contacts In the order they are to be listed.
     * @return bool False when there is no such group.
     * @throws InvalidArgumentException When there are more than MAX_CONTACTS.
     */
    public function saveContacts(int $groupId, array $contacts): bool;
}
