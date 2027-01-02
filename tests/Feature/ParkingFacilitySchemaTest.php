<?php

namespace Tests\Feature;

use App\Models\ParkingFacility;
use App\Models\ParkingSpace;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParkingFacilitySchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_facility_floor_and_space_relationships_are_persisted(): void
    {
        $facility = ParkingFacility::query()->create([
            'name' => 'Central Plaza',
            'timezone' => 'Asia/Kolkata',
        ]);

        $floor = $facility->floors()->create([
            'floor_number' => 1,
            'name' => 'Ground',
        ]);

        $space = $floor->spaces()->create([
            'code' => 'G-001',
            'space_type' => ParkingSpace::TYPE_EV,
        ]);

        $this->assertSame($facility->id, $space->floor->facility->id);
        $this->assertSame(ParkingSpace::STATUS_AVAILABLE, $space->status);
        $this->assertTrue($space->is_active);
        $this->assertSame(1, $facility->floors()->count());
    }

    public function test_floor_number_must_be_positive(): void
    {
        $facility = ParkingFacility::query()->create(['name' => 'West Garage']);

        $this->expectException(QueryException::class);

        $facility->floors()->create([
            'floor_number' => 0,
            'name' => 'Invalid',
        ]);
    }

    public function test_floor_number_is_unique_within_a_facility(): void
    {
        $facility = ParkingFacility::query()->create(['name' => 'North Garage']);

        $facility->floors()->create(['floor_number' => 1, 'name' => 'Ground']);

        $this->expectException(QueryException::class);

        $facility->floors()->create(['floor_number' => 1, 'name' => 'Duplicate']);
    }

    public function test_space_code_is_unique_within_a_floor(): void
    {
        $facility = ParkingFacility::query()->create(['name' => 'South Garage']);
        $floor = $facility->floors()->create(['floor_number' => 1, 'name' => 'Ground']);

        $floor->spaces()->create(['code' => 'A-01']);

        $this->expectException(QueryException::class);

        $floor->spaces()->create(['code' => 'A-01']);
    }

    public function test_database_rejects_unsupported_space_statuses(): void
    {
        $facility = ParkingFacility::query()->create(['name' => 'East Garage']);
        $floor = $facility->floors()->create(['floor_number' => 1, 'name' => 'Ground']);

        $this->expectException(QueryException::class);

        $floor->spaces()->create([
            'code' => 'E-01',
            'status' => 'reserved',
        ]);
    }
}
