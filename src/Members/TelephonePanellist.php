<?php

declare(strict_types=1);

namespace Unity\Members;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Who counts as a telephone panellist: whoever is marked as one.
 *
 * Until Unity 2.507 it also took being a certified telephone responder. The
 * two are separate now, and {@see Interfaces\Member::isTelephonePanellist()} is
 * the stored choice.
 *
 * @deprecated Kept because TSML for Unity 2.506 and earlier call it.
 */
final class TelephonePanellist
{
    /**
     * Whether a member with these values is a panellist.
     *
     * @param bool                   $marked             Whether the member is marked as a panellist
     * @param bool                   $telephoneResponder No longer makes a difference
     * @param ResponderCertification $certification      No longer makes a difference
     */
    public static function resolve(
        bool $marked,
        bool $telephoneResponder,
        ResponderCertification $certification
    ): bool {
        return $marked;
    }
}
