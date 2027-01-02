<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParkingSpace extends Model
{
    use HasFactory;

    public const TYPE_STANDARD = 'standard';

    public const TYPE_ACCESSIBLE = 'accessible';

    public const TYPE_EV = 'ev';

    public const TYPE_MOTORCYCLE = 'motorcycle';

    public const STATUS_AVAILABLE = 'available';

    public const STATUS_OCCUPIED = 'occupied';

    public const STATUS_OUT_OF_SERVICE = 'out_of_service';

    protected $fillable = [
        'floor_id',
        'code',
        'space_type',
        'status',
        'is_active',
    ];

    protected $attributes = [
        'space_type' => self::TYPE_STANDARD,
        'status' => self::STATUS_AVAILABLE,
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function floor(): BelongsTo
    {
        return $this->belongsTo(ParkingFloor::class, 'floor_id');
    }
}
