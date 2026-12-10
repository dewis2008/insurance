<?php

namespace Tests\Unit;

use App\Models\Car;
use App\Models\Owner;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class CarTest extends TestCase
{
    public function test_car_belongs_to_owner(): void
    {
        $relationship = (new Car())->owner();

        $this->assertInstanceOf(BelongsTo::class, $relationship);
        $this->assertSame(Owner::class, $relationship->getRelated()::class);
        $this->assertSame('owner_id', $relationship->getForeignKeyName());
    }
}
