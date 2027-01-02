<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParkingFloor extends Model
{
    use HasFactory;

    protected $fillable = ['facility_id', 'floor_number', 'name'];

    protected function casts(): array
    {
        return ['floor_number' => 'integer'];
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(ParkingFacility::class, 'facility_id');
    }

    public function spaces(): HasMany
    {
        return $this->hasMany(ParkingSpace::class, 'floor_id');
    }
}
