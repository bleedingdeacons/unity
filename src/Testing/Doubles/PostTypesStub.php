<?php

declare(strict_types=1);

namespace Unity\Testing\Doubles;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\Interfaces\PostTypes;

/**
 * Post types for tests, named as they are on a real site unless a test says
 * otherwise.
 */
final readonly class PostTypesStub implements PostTypes
{
    /**
     * @param non-empty-string $member
     * @param non-empty-string $position
     * @param non-empty-string $meeting
     * @param non-empty-string $group
     * @param non-empty-string $intergroupMeeting
     * @param non-empty-string $privacyPolicy
     */
    public function __construct(
        private string $member = 'intergroup-member',
        private string $position = 'intergroup-position',
        private string $meeting = 'tsml_meeting',
        private string $group = 'tsml_group',
        private string $intergroupMeeting = 'intergroup-meeting',
        private string $privacyPolicy = 'privacy-policy',
    ) {
    }

    public function member(): string
    {
        return $this->member;
    }

    public function position(): string
    {
        return $this->position;
    }

    public function meeting(): string
    {
        return $this->meeting;
    }

    public function group(): string
    {
        return $this->group;
    }

    public function intergroupMeeting(): string
    {
        return $this->intergroupMeeting;
    }

    public function privacyPolicy(): string
    {
        return $this->privacyPolicy;
    }
}
