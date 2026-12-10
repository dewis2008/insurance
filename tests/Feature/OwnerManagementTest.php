<?php

namespace Tests\Feature;

use App\Models\Owner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_index_displays_owners(): void
    {
        $this->createOwner([
            'name' => 'Ona',
            'surname' => 'Onaite',
            'email' => 'ona@example.com',
        ]);

        $this->get(route('owners.index'))
            ->assertOk()
            ->assertSee('Ona')
            ->assertSee('Onaite')
            ->assertSee('ona@example.com');
    }

    public function test_admin_can_create_owner(): void
    {
        $admin = User::factory()->create(['type' => 'admin']);

        $response = $this->actingAs($admin)->post(route('owners.store'), [
            'name' => 'Jonas',
            'surname' => 'Jonaitis',
            'phone' => '861234567',
            'email' => 'jonas@example.com',
            'address' => 'Kaunas',
        ]);

        $response->assertRedirect(route('owners.index'));
        $this->assertDatabaseHas('owners', [
            'name' => 'Jonas',
            'surname' => 'Jonaitis',
            'email' => 'jonas@example.com',
        ]);
    }

    public function test_regular_user_cannot_create_owner(): void
    {
        $user = User::factory()->create(['type' => 'user']);

        $this->actingAs($user)->post(route('owners.store'), [
            'name' => 'Blocked',
            'surname' => 'User',
            'phone' => '860000000',
            'email' => 'blocked@example.com',
            'address' => 'Vilnius',
        ])->assertForbidden();

        $this->assertDatabaseMissing('owners', ['email' => 'blocked@example.com']);
    }

    public function test_admin_can_update_owner(): void
    {
        $admin = User::factory()->create(['type' => 'admin']);
        $owner = $this->createOwner(['address' => 'Old address']);

        $response = $this->actingAs($admin)->put(route('owners.update', $owner), [
            'name' => 'Updated',
            'surname' => 'Owner',
            'phone' => '869999999',
            'email' => 'updated@example.com',
            'address' => 'New address',
        ]);

        $response->assertRedirect(route('owners.index'));
        $this->assertDatabaseHas('owners', [
            'id' => $owner->id,
            'name' => 'Updated',
            'address' => 'New address',
        ]);
    }

    public function test_admin_can_delete_owner(): void
    {
        $admin = User::factory()->create(['type' => 'admin']);
        $owner = $this->createOwner();

        $response = $this->actingAs($admin)->delete(route('owners.destroy', $owner));

        $response->assertRedirect(route('owners.index'));
        $this->assertDatabaseMissing('owners', ['id' => $owner->id]);
    }

    private function createOwner(array $attributes = []): Owner
    {
        return Owner::create(array_merge([
            'name' => 'Petras',
            'surname' => 'Petraitis',
            'phone' => '860000000',
            'email' => fake()->unique()->safeEmail(),
            'address' => 'Vilnius',
        ], $attributes));
    }
}
