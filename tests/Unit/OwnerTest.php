<?php

namespace Tests\Unit;

use App\Models\Car;
use App\Models\Owner;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

class OwnerTest extends TestCase
{
    public function test_owner_has_many_cars(): void
    {
        $relationship = (new Owner())->cars();

        $this->assertInstanceOf(HasMany::class, $relationship);
        $this->assertSame(Car::class, $relationship->getRelated()::class);
        $this->assertSame('owner_id', $relationship->getForeignKeyName());
    }
}
