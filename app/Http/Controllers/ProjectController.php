<?php

namespace App\Http\Controllers;

use App\Enums\UnitStatus;
use App\Models\Building;
use App\Models\Floor;
use App\Models\Room;
use App\Models\Unit;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Javna stranica projekta. Tekstovi su u config/project.php, a stanovi, fasade
 * i tlocrti iz baze -- ovdje se pripremaju kao JSON za interaktivni odabir stanova.
 */
class ProjectController extends Controller
{
    public function __invoke(): View
    {
        $buildings = Building::query()
            ->with(['floors.units.rooms'])
            ->orderBy('name')
            ->get();

        $units = $buildings
            ->flatMap(fn (Building $building) => $building->floors->flatMap(
                fn (Floor $floor) => $floor->units->map(fn (Unit $unit) => $this->unitPayload($unit, $building, $floor))
            ))
            ->values();

        return view('project.home', [
            'units' => $units,
            'facades' => $this->facadesPayload($buildings),
            'levels' => $this->levelsSummary($units),
            'counts' => collect(UnitStatus::cases())->mapWithKeys(fn (UnitStatus $s) => [$s->value => $units->where('status', $s->value)->count()]),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function unitPayload(Unit $unit, Building $building, Floor $floor): array
    {
        $rooms = $unit->rooms->sortBy('id');

        return [
            'id' => $unit->id,
            'code' => $unit->code,
            'building' => $building->name,
            'buildingId' => $building->id,
            'floor' => $floor->label,
            'floorOrder' => $floor->order,
            'rooms' => $unit->room_count,
            'roomLabel' => $unit->roomLabel(),
            'area' => (float) $unit->area_m2,
            'outdoor' => round($unit->outdoorArea(), 2),
            'yard' => $unit->yard_area_m2 !== null ? (float) $unit->yard_area_m2 : null,
            'sheet' => route('units.sheet', $unit),
            'price' => $unit->price !== null ? (float) $unit->price : null,
            'status' => $unit->status->value,
            'statusLabel' => $unit->status->label(),
            'description' => $unit->description,
            'plan' => $unit->floor_plan_image ? Storage::disk('public')->url($unit->floor_plan_image) : null,
            'interior' => $rooms->where('is_outdoor', false)->map(fn (Room $room) => [
                'id' => $room->id,
                'name' => $room->name,
                'area' => $room->area_m2 !== null ? (float) $room->area_m2 : null,
                'points' => $room->polygon,
            ])->values(),
            'exterior' => $rooms->where('is_outdoor', true)->map(fn (Room $room) => [
                'name' => $room->name,
                'area' => $room->area_m2 !== null ? (float) $room->area_m2 : null,
            ])->values(),
        ];
    }

    /**
     * Fasade s poligonima katova; svaki kat zna koji su stanovi na njemu.
     */
    protected function facadesPayload(Collection $buildings): Collection
    {
        return $buildings
            ->filter(fn (Building $building) => $building->facade_image)
            ->map(fn (Building $building) => [
                'id' => $building->id,
                'name' => $building->name,
                'image' => Storage::disk('public')->url($building->facade_image),
                'floors' => $building->floors
                    ->filter(fn (Floor $floor) => ! empty($floor->polygon))
                    ->map(fn (Floor $floor) => [
                        'id' => $floor->id,
                        'label' => $floor->label,
                        'order' => $floor->order,
                        'points' => $floor->polygon,
                        'units' => $floor->units->pluck('code')->values(),
                    ])->values(),
            ])->values();
    }

    /**
     * Sažetak po etažama ("Prizemlje: 2 stana, 64 m², do 27 m² vanjskog prostora").
     */
    protected function levelsSummary(Collection $units): Collection
    {
        return $units
            ->groupBy('floorOrder')
            ->sortKeys()
            ->map(fn (Collection $group, $order) => [
                'order' => (int) $order,
                'label' => $group->first()['floor'],
                'count' => $group->count(),
                'roomLabel' => $group->pluck('roomLabel')->filter()->unique()->implode(' / '),
                'area' => $group->min('area') === $group->max('area')
                    ? $group->min('area')
                    : [$group->min('area'), $group->max('area')],
                'outdoor' => $group->max('outdoor'),
                'available' => $group->where('status', UnitStatus::Dostupno->value)->count(),
            ])->values();
    }
}
