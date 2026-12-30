<?php

declare(strict_types=1);

namespace Unity\Testing\Doubles;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use InvalidArgumentException;
use Unity\Contacts\Interfaces\Contact;
use Unity\Groups\Interfaces\GroupContactWriter;

/**
 * Keeps what was written, by group id.
 */
final class InMemoryGroupContactWriter implements GroupContactWriter
{
    /** @var array<int, string> */
    public array $emails = [];

    /** @var array<int, array<int, Contact>> */
    public array $contacts = [];

    /**
     * @param array<int, int>|null $groupIds The groups there are. Null for any.
     */
    public function __construct(private ?array $groupIds = null)
    {
    }

    public function saveEmail(int $groupId, string $email): bool
    {
        if (!$this->exists($groupId)) {
            return false;
        }

        $this->emails[$groupId] = $email;

        return true;
    }

    public function saveContacts(int $groupId, array $contacts): bool
    {
        if (count($contacts) > self::MAX_CONTACTS) {
            throw new InvalidArgumentException('A group has at most ' . self::MAX_CONTACTS . ' contacts.');
        }
        if (!$this->exists($groupId)) {
            return false;
        }

        $this->contacts[$groupId] = array_values($contacts);

        return true;
    }

    private function exists(int $groupId): bool
    {
        return $this->groupIds === null || in_array($groupId, $this->groupIds, true);
    }
}
