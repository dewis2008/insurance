<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Owner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_car_index_displays_cars_with_their_owner(): void
    {
        $owner = $this->createOwner(['name' => 'Jonas', 'surname' => 'Jonaitis']);
        $this->createCar([
            'brand' => 'Toyota',
            'model' => 'Corolla',
            'owner_id' => $owner->id,
        ]);

        $this->get(route('cars.index'))
            ->assertOk()
            ->assertSee('Toyota')
            ->assertSee('Corolla')
            ->assertSee('Jonas')
            ->assertSee('Jonaitis');
    }

    public function test_admin_can_create_car(): void
    {
        $admin = User::factory()->create(['type' => 'admin']);
        $owner = $this->createOwner();

        $response = $this->actingAs($admin)->post(route('cars.store'), [
            'brand' => 'BMW',
            'model' => '320',
            'year' => 2020,
            'color' => 'Black',
            'price' => 19000,
            'engine' => '2.0',
            'fuel_type' => 'Diesel',
            'mileage' => 85000,
            'vin' => 'WBATESTVIN000001',
            'owner_id' => $owner->id,
        ]);

        $response->assertRedirect(route('cars.index'));
        $this->assertDatabaseHas('cars', [
            'brand' => 'BMW',
            'model' => '320',
            'vin' => 'WBATESTVIN000001',
            'owner_id' => $owner->id,
        ]);
    }

    public function test_regular_user_cannot_create_car(): void
    {
        $user = User::factory()->create(['type' => 'user']);

        $this->actingAs($user)->post(route('cars.store'), [
            'brand' => 'Audi',
            'model' => 'A4',
            'year' => 2019,
            'price' => 15000,
        ])->assertForbidden();

        $this->assertDatabaseMissing('cars', ['brand' => 'Audi', 'model' => 'A4']);
    }

    public function test_admin_can_update_car(): void
    {
        $admin = User::factory()->create(['type' => 'admin']);
        $car = $this->createCar(['brand' => 'Ford', 'model' => 'Focus']);

        $response = $this->actingAs($admin)->put(route('cars.update', $car), [
            'brand' => 'Ford',
            'model' => 'Mondeo',
            'year' => 2021,
            'color' => 'Blue',
            'price' => 21000,
            'engine' => '2.0',
            'fuel_type' => 'Petrol',
            'mileage' => 40000,
            'vin' => 'FORDTESTVIN0001',
            'owner_id' => null,
        ]);

        $response->assertRedirect(route('cars.index'));
        $this->assertDatabaseHas('cars', [
            'id' => $car->id,
            'model' => 'Mondeo',
            'color' => 'Blue',
        ]);
    }

    public function test_admin_can_delete_car(): void
    {
        $admin = User::factory()->create(['type' => 'admin']);
        $car = $this->createCar();

        $response = $this->actingAs($admin)->delete(route('cars.destroy', $car));

        $response->assertRedirect(route('cars.index'));
        $this->assertDatabaseMissing('cars', ['id' => $car->id]);
    }

    private function createOwner(array $attributes = []): Owner
    {
        return Owner::create(array_merge([
            'name' => 'Petras',
            'surname' => 'Petraitis',
            'phone' => '860000000',
            'email' => 'petras@example.com',
            'address' => 'Vilnius',
        ], $attributes));
    }

    private function createCar(array $attributes = []): Car
    {
        return Car::create(array_merge([
            'brand' => 'Volkswagen',
            'model' => 'Golf',
            'year' => 2018,
            'color' => 'White',
            'price' => 12000,
            'engine' => '1.6',
            'fuel_type' => 'Diesel',
            'mileage' => 120000,
            'vin' => fake()->unique()->bothify('VIN############'),
            'owner_id' => null,
        ], $attributes));
    }
}
