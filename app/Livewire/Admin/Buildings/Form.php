<?php

namespace App\Livewire\Admin\Buildings;

use App\Enums\BuildingType;
use App\Models\Building;
use App\Support\ImageUploads;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Objekat')]
class Form extends Component
{
    use WithFileUploads;

    public ?Building $building = null;

    public string $name = '';

    public string $type = '';

    public string $address = '';

    public $facade_image = null;

    public function mount(?Building $building = null): void
    {
        $this->building = $building;
        $this->type = BuildingType::Zgrada->value;

        if ($building) {
            $this->authorize('update', $building);

            $this->name = $building->name;
            $this->type = $building->type->value;
            $this->address = (string) $building->address;
        }
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:'.implode(',', array_column(BuildingType::cases(), 'value'))],
            'address' => ['nullable', 'string', 'max:255'],
            'facade_image' => ['nullable', 'image', 'max:8192'],
        ];
    }

    public function save(): void
    {
        $validated = $this->validate();

        $building = $this->building ?? new Building;
        $building->fill($validated);

        if ($this->facade_image) {
            $building->facade_image = ImageUploads::storeAsWebp($this->facade_image, 'buildings/facades');
        }

        $building->save();

        session()->flash('status', 'Objekat je spremljen.');

        $this->redirect(route('admin.buildings.show', $building), navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.buildings.form', [
            'routePrefix' => 'admin.',
        ])->layout('layouts.admin');
    }
}
