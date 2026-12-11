<?php

namespace Tests\Unit;

use App\Enums\DocumentStatus;
use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

class DocumentStatusTest extends TestCase
{
    public function test_allowed_status_transitions_follow_trd_rules(): void
    {
        $this->assertTrue(DocumentStatus::Draft->canTransitionTo(DocumentStatus::Review, UserRole::Staff, true));
        $this->assertFalse(DocumentStatus::Draft->canTransitionTo(DocumentStatus::Review, UserRole::Staff, false));
        $this->assertFalse(DocumentStatus::Draft->canTransitionTo(DocumentStatus::Approved, UserRole::Admin, true));

        $this->assertTrue(DocumentStatus::Review->canTransitionTo(DocumentStatus::Approved, UserRole::Admin, false));
        $this->assertTrue(DocumentStatus::Review->canTransitionTo(DocumentStatus::Draft, UserRole::Admin, false));
        $this->assertFalse(DocumentStatus::Review->canTransitionTo(DocumentStatus::Approved, UserRole::Staff, true));

        $this->assertTrue(DocumentStatus::Approved->canTransitionTo(DocumentStatus::Archived, UserRole::Admin, false));
        $this->assertFalse(DocumentStatus::Approved->canTransitionTo(DocumentStatus::Archived, UserRole::Staff, true));

        $this->assertTrue(DocumentStatus::Archived->canTransitionTo(DocumentStatus::Approved, UserRole::Admin, false));
        $this->assertFalse(DocumentStatus::Archived->canTransitionTo(DocumentStatus::Approved, UserRole::Staff, true));
    }
}
