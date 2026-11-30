<div class="relative">
    @if ($sent)
        <div class="flex min-h-[420px] flex-col items-start justify-center">
            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-leaf text-cream">
                <svg viewBox="0 0 20 20" fill="none" class="h-5 w-5"><path d="M4 10.5l4 4 8-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <h3 class="mt-6 font-display text-3xl font-light text-soot">Hvala, upit je zaprimljen.</h3>
            <p class="mt-3 max-w-sm text-[15px] leading-relaxed text-soot-600">Javit ćemo vam se u najkraćem roku s dodatnim informacijama i terminom za razgovor.</p>
            <button type="button" wire:click="$set('sent', false)" class="pl-btn mt-8 border border-soot/20 text-soot hover:border-soot">Pošalji novi upit</button>
        </div>
    @else
        <form wire:submit="submit" class="space-y-7" novalidate>
            <div class="grid gap-7 sm:grid-cols-2">
                <label class="block">
                    <span class="eyebrow text-soot-600">Ime i prezime *</span>
                    <input wire:model="name" type="text" autocomplete="name" class="pl-input" required>
                    @error('name') <span class="mt-1.5 block text-xs text-clay-dark">{{ $message }}</span> @enderror
                </label>
                <label class="block">
                    <span class="eyebrow text-soot-600">E-mail *</span>
                    <input wire:model="email" type="email" autocomplete="email" class="pl-input" required>
                    @error('email') <span class="mt-1.5 block text-xs text-clay-dark">{{ $message }}</span> @enderror
                </label>
                <label class="block">
                    <span class="eyebrow text-soot-600">Telefon</span>
                    <input wire:model="phone" type="tel" autocomplete="tel" class="pl-input">
                </label>
                <label class="block">
                    <span class="eyebrow text-soot-600">Stan</span>
                    <select wire:model="unitCode" class="pl-input cursor-pointer bg-none pr-6">
                        <option value="">Općeniti upit</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->code }}" @disabled($unit->status === \App\Enums\UnitStatus::Prodano)>
                                Stan {{ $unit->code }} · {{ $unit->floor?->label }} · {{ number_format((float) $unit->area_m2, 2, ',', '.') }} m²{{ $unit->status === \App\Enums\UnitStatus::Dostupno ? '' : ' · '.mb_strtolower($unit->status->label()) }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>

            <label class="block">
                <span class="eyebrow text-soot-600">Poruka</span>
                <textarea wire:model="message" rows="3" class="pl-input resize-none" placeholder="Npr. zanima me cijena, dinamika gradnje ili termin razgledavanja."></textarea>
            </label>

            <div class="hidden" aria-hidden="true">
                <label>Web stranica <input wire:model="website" type="text" tabindex="-1" autocomplete="off"></label>
            </div>

            <label class="flex items-start gap-3 text-[13px] leading-relaxed text-soot-600">
                <input wire:model="consent" type="checkbox" class="mt-0.5 h-4 w-4 rounded-sm border-soot/30 text-clay focus:ring-clay">
                <span>Slažem se da se moji podaci koriste isključivo za odgovor na ovaj upit.</span>
            </label>
            @error('consent') <span class="-mt-4 block text-xs text-clay-dark">{{ $message }}</span> @enderror

            <button type="submit" class="pl-btn w-full bg-soot text-cream hover:bg-clay sm:w-auto" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="submit">Pošalji upit</span>
                <span wire:loading wire:target="submit">Šaljem…</span>
                <svg viewBox="0 0 20 20" fill="none" class="h-4 w-4"><path d="M4 10h12m-5-5l5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </form>
    @endif
</div>
