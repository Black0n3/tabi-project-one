<?php

namespace App\Livewire\Admin\Units;

use App\Models\Room;
use App\Models\Unit;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Jedinica')]
class ShowPage extends Component
{
    public Unit $unit;

    public function mount(Unit $unit): void
    {
        $this->authorize('view', $unit);

        $this->unit = $unit;
    }

    public function deleteRoom(Room $room): void
    {
        $this->authorize('delete', $room);

        $room->delete();

        session()->flash('status', 'Prostorija "'.$room->name.'" je obrisana.');
    }

    public function render()
    {
        $this->unit->load('building', 'floor');

        $rooms = $this->unit->rooms;

        return view('livewire.admin.units.show-page', [
            'rooms' => $rooms,
            'routePrefix' => 'admin.',
        ])->layout('layouts.admin');
    }
}
