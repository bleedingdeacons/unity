<?php

declare(strict_types=1);

namespace Unity\Core;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Which records a query looks among.
 */
enum RecordStatus
{
    /** Those in use. What every query means unless it says otherwise. */
    case Published;

    /** Drafts and everything else that is not in the bin. */
    case Any;

    /** Only those in the bin. */
    case Trashed;
}
