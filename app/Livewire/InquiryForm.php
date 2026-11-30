<?php

namespace App\Livewire;

use App\Models\Inquiry;
use App\Models\Unit;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Obrazac za upit na javnoj stranici. Upit se sprema u bazu i vidi u adminu (Upiti).
 */
class InquiryForm extends Component
{
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $unitCode = '';

    public string $message = '';

    public bool $consent = false;

    /** Zamka za botove -- ljudi ovo polje ne vide. */
    public string $website = '';

    public bool $sent = false;

    #[On('inquire-unit')]
    public function selectUnit(string $code): void
    {
        $this->unitCode = $code;
        $this->sent = false;
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'unitCode' => ['nullable', 'string', 'exists:units,code'],
            'message' => ['nullable', 'string', 'max:3000'],
            'consent' => ['accepted'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Upišite ime i prezime.',
            'email.required' => 'Upišite e-mail adresu.',
            'email.email' => 'E-mail adresa nije ispravna.',
            'consent.accepted' => 'Potrebna je privola za obradu podataka.',
        ];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        if ($this->website !== '') {
            $this->sent = true;

            return;
        }

        $key = 'inquiry:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', 'Poslali ste previše upita. Pokušajte ponovno za nekoliko minuta.');

            return;
        }

        RateLimiter::hit($key, 600);

        Inquiry::create([
            'unit_id' => $validated['unitCode'] ? Unit::where('code', $validated['unitCode'])->value('id') : null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?: null,
            'message' => $validated['message'] ?: null,
        ]);

        $this->reset(['name', 'email', 'phone', 'unitCode', 'message', 'consent']);
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.inquiry-form', [
            'units' => Unit::query()->with('floor')->orderBy('code')->get(['id', 'code', 'floor_id', 'room_count', 'area_m2', 'status']),
        ]);
    }
}
