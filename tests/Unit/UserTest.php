<?php

namespace Tests\Unit;

use App\Models\User;
use Tests\TestCase;

class UserTest extends TestCase
{
    public function test_user_is_admin_when_type_is_admin(): void
    {
        $user = new User(['type' => 'admin']);

        $this->assertTrue($user->isAdmin());
    }

    public function test_user_is_not_admin_when_type_is_user(): void
    {
        $user = new User(['type' => 'user']);

        $this->assertFalse($user->isAdmin());
    }
}
