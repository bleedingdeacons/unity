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
 * number of these. A member with none set is available at all of them, which is
 * {@see self::All}; it never appears beside another time. The case values are the ACF choice values verbatim —
 * changing one here without changing the field export (and migrating the
 * stored postmeta) makes every member who ticked it read as if they had not.
 */
enum Availability: string
{
    case All = 'All';
    case Day = 'Day';
    case Evening = 'Evening';
    case Weekends = 'Weekends';

    /**
     * The times to use for a member with these set: never empty.
     *
     * Another time wins over All. All is ticked by default in the edit form, so
     * the two together mean somebody added a time and left All as it was.
     *
     * @param array<int, self> $times
     * @return non-empty-list<self> In the order they are declared here
     */
    public static function resolve(array $times): array
    {
        $chosen = array_values(array_filter(
            self::cases(),
            static fn (self $time): bool => $time !== self::All && in_array($time, $times, true)
        ));

        return $chosen === [] ? [self::All] : $chosen;
    }

    /**
     * The ticked times, as {@see self::resolve()} settles them.
     *
     * ACF returns null/false/'' when nothing is ticked, and keeps a stale
     * string if a choice is later renamed. Neither is worth an error on a read
     * path, so anything unknown is left out.
     *
     * @param mixed $value Raw value as returned by get_field()
     * @return non-empty-list<self>
     */
    public static function fromAcfValue(mixed $value): array
    {
        $ticked = (array) ($value ?: []);

        return self::resolve(array_filter(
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
