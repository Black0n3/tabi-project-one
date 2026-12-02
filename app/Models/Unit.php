<?php

namespace App\Models;

use App\Enums\UnitStatus;
use App\Enums\UnitType;
use Database\Factories\UnitFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'building_id',
    'floor_id',
    'code',
    'type',
    'area_m2',
    'yard_area_m2',
    'room_count',
    'price',
    'status',
    'description',
    'floor_plan_image',
    'polygon',
    'is_featured',
])]
class Unit extends Model
{
    /** @use HasFactory<UnitFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'type' => UnitType::class,
            'status' => UnitStatus::class,
            'area_m2' => 'decimal:2',
            'yard_area_m2' => 'decimal:2',
            'room_count' => 'integer',
            'price' => 'decimal:2',
            'polygon' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    /**
     * "Dvosobni", "Trosobni"... -- kako se stanovi uobičajeno oglašavaju.
     */
    public function roomLabel(): ?string
    {
        return match (true) {
            $this->room_count === null => null,
            $this->room_count === 1 => 'Jednosobni',
            $this->room_count === 2 => 'Dvosobni',
            $this->room_count === 3 => 'Trosobni',
            $this->room_count === 4 => 'Četverosobni',
            $this->room_count === 5 => 'Peterosobni',
            default => $this->room_count.'-sobni',
        };
    }

    /**
     * Zbroj terasa, lođa i vrtova (prostorije označene kao vanjske).
     */
    public function outdoorArea(): float
    {
        return (float) $this->rooms->where('is_outdoor', true)->sum(fn (Room $room) => (float) $room->area_m2);
    }
}
