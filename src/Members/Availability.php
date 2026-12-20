<?php

declare(strict_types=1);

namespace Unity\Members;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * A time when a member is available for service.
 *
 * Backed by the `availability` ACF checkbox field, so a member can have any
 * number of these. The case values are the ACF choice values verbatim —
 * changing one here without changing the field export (and migrating the
 * stored postmeta) makes every member who ticked it read as if they had not.
 */
enum Availability: string
{
    case Day = 'Day';
    case Evening = 'Evening';
    case Weekends = 'Weekends';

    /**
     * The ticked times, in the order they are declared here.
     *
     * ACF returns null/false/'' when nothing is ticked, and keeps a stale
     * string if a choice is later renamed. Neither is worth an error on a read
     * path, so anything unknown is left out.
     *
     * @param mixed $value Raw value as returned by get_field()
     * @return array<int, self>
     */
    public static function fromAcfValue(mixed $value): array
    {
        $ticked = (array) ($value ?: []);

        return array_values(array_filter(
            self::cases(),
            static fn (self $time): bool => in_array($time->value, $ticked, true)
        ));
    }

    /**
     * Human-readable label for admin screens and REST payloads.
     */
    public function label(): string
    {
        return $this->value;
    }
}
