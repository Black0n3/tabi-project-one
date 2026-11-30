<?php

namespace App\Livewire\Admin;

use App\Enums\UnitStatus;
use App\Models\Building;
use App\Models\Inquiry;
use App\Models\Unit;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Početna admina: objekti projekta i brza prodajna tablica (status i cijena
 * svakog stana mijenjaju se izravno u retku, bez otvaranja forme).
 */
#[Title('Nadzorna ploča')]
class DashboardPage extends Component
{
    public function setStatus(int $unitId, string $status): void
    {
        validator(['status' => $status], ['status' => ['required', Rule::enum(UnitStatus::class)]])->validate();

        $unit = Unit::findOrFail($unitId);
        $this->authorize('update', $unit);
        $unit->update(['status' => $status]);

        session()->flash('status', 'Stan '.$unit->code.': '.$unit->status->label().'.');
    }

    public function setPrice(int $unitId, ?string $price): void
    {
        $price = $price === null ? null : trim(str_replace(['.', ' ', '€'], '', $price));
        $price = $price === '' || $price === null ? null : str_replace(',', '.', $price);

        validator(['price' => $price], ['price' => ['nullable', 'numeric', 'min:0']])->validate();

        $unit = Unit::findOrFail($unitId);
        $this->authorize('update', $unit);
        $unit->update(['price' => $price]);

        session()->flash('status', 'Stan '.$unit->code.': cijena je spremljena.');
    }

    public function deleteBuilding(int $buildingId): void
    {
        $building = Building::findOrFail($buildingId);
        $this->authorize('delete', $building);
        $building->delete();

        session()->flash('status', 'Objekat "'.$building->name.'" je obrisan.');
    }

    public function render()
    {
        $units = Unit::query()
            ->with(['building', 'floor'])
            ->get()
            ->sortBy(fn (Unit $unit) => [$unit->building?->name, $unit->floor?->order, $unit->code])
            ->values();

        return view('livewire.admin.dashboard-page', [
            'buildings' => Building::query()->withCount(['floors', 'units'])->orderBy('name')->get(),
            'units' => $units,
            'counts' => collect(UnitStatus::cases())->mapWithKeys(fn (UnitStatus $s) => [$s->value => $units->where('status', $s)->count()]),
            'unreadInquiries' => Inquiry::unread()->count(),
        ])->layout('layouts.admin');
    }
}
