<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_view_public_owner_and_car_lists(): void
    {
        $this->get(route('owners.index'))->assertOk();
        $this->get(route('cars.index'))->assertOk();
    }

    public function test_guests_are_redirected_from_protected_write_pages(): void
    {
        $this->get(route('owners.create'))->assertRedirect('/login');
        $this->get(route('cars.create'))->assertRedirect('/login');
    }

    public function test_regular_users_are_forbidden_from_admin_write_pages(): void
    {
        $user = User::factory()->create(['type' => 'user']);

        $this->actingAs($user)->get(route('owners.create'))->assertForbidden();
        $this->actingAs($user)->get(route('cars.create'))->assertForbidden();
    }

    public function test_admin_users_can_access_write_pages(): void
    {
        $admin = User::factory()->create(['type' => 'admin']);

        $this->actingAs($admin)->get(route('owners.create'))->assertOk();
        $this->actingAs($admin)->get(route('cars.create'))->assertOk();
    }
}
