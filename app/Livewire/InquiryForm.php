<?php

namespace App\Livewire;

use App\Models\Inquiry;
use App\Models\Unit;
use App\Support\PortalProject;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Obrazac za upit na javnoj stranici. Upit ide u centralni portal; bez portala, ili ako
 * ga portal ne primi, sprema se u vlastitu bazu i vidi u adminu (Upiti).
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
            'unitCode' => ['nullable', 'string', Rule::in($this->units()->pluck('code'))],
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

    public function submit(PortalProject $portal): void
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

        $inquiry = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?: null,
            'message' => $validated['message'] ?: null,
        ];
        $unitCode = $validated['unitCode'] ?: null;

        // Upit se ne smije izgubiti: ako ga portal ne primi, ostaje ovdje.
        if (! $portal->sendInquiry([...$inquiry, 'unit_code' => $unitCode])) {
            Inquiry::create([...$inquiry, 'unit_id' => $unitCode ? Unit::where('code', $unitCode)->value('id') : null]);
        }

        $this->reset(['name', 'email', 'phone', 'unitCode', 'message', 'consent']);
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.inquiry-form', ['units' => $this->units()]);
    }

    /**
     * Stanovi za izbornik, iz istog izvora kao i ostatak stranice.
     *
     * @return Collection<int, array{code: string, floor: ?string, area: float, status: string}>
     */
    protected function units(): Collection
    {
        $portal = app(PortalProject::class);

        if ($project = $portal->data()) {
            return $portal->units($project)
                ->map(fn (array $unit) => ['code' => $unit['code'], 'floor' => $unit['floor'], 'area' => $unit['area'], 'status' => $unit['status']])
                ->sortBy('code')
                ->values();
        }

        return Unit::query()->with('floor')->orderBy('code')->get()
            ->map(fn (Unit $unit) => ['code' => $unit->code, 'floor' => $unit->floor?->label, 'area' => (float) $unit->area_m2, 'status' => $unit->status->value]);
    }
}
