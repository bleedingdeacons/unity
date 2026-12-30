<?php

declare(strict_types=1);

namespace Unity\Core\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * The WordPress post type each of Unity's models is stored as.
 *
 * Supplied by whatever stores them, tsml-for-unity on every site so far. It
 * replaces reading `POST_TYPE` out of {@see Configuration::getConfig()}, where
 * a name nobody published was an empty string in a hook name or a query, and
 * said nothing.
 *
 * Models that are not posts, such as committees, are not here, and neither are
 * locations, which nothing outside their own repository looks up by type.
 */
interface PostTypes
{
    /** @return non-empty-string */
    public function member(): string;

    /** @return non-empty-string */
    public function position(): string;

    /** @return non-empty-string */
    public function meeting(): string;

    /** @return non-empty-string */
    public function group(): string;

    /** @return non-empty-string */
    public function intergroupMeeting(): string;

    /** @return non-empty-string */
    public function privacyPolicy(): string;
}
