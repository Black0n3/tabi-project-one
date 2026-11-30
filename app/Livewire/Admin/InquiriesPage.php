<?php

namespace App\Livewire\Admin;

use App\Models\Inquiry;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Upiti')]
class InquiriesPage extends Component
{
    use WithPagination;

    public function toggleRead(int $inquiryId): void
    {
        $inquiry = Inquiry::findOrFail($inquiryId);
        $inquiry->forceFill(['read_at' => $inquiry->read_at ? null : now()])->save();
    }

    public function delete(int $inquiryId): void
    {
        Inquiry::findOrFail($inquiryId)->delete();

        session()->flash('status', 'Upit je obrisan.');
    }

    public function render()
    {
        return view('livewire.admin.inquiries-page', [
            'inquiries' => Inquiry::query()->with('unit.building')->latest()->paginate(20),
        ])->layout('layouts.admin');
    }
}
