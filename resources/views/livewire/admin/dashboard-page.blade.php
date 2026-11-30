<div>
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">{{ config('project.name') }}</p>
            <h2 class="mt-1 font-extrabold text-2xl tracking-tight text-navy-900">{{ __('Nadzorna ploča') }}</h2>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('home') }}" target="_blank" class="text-sm font-semibold text-brand hover:underline">{{ __('Javna stranica') }} ↗</a>
            <a href="{{ route('admin.buildings.create') }}" wire:navigate>
                <x-primary-button type="button">+ {{ __('Novi objekat') }}</x-primary-button>
            </a>
        </div>
    </div>

    @if (session('status'))
        <div class="mb-6 rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
        @foreach ([
            ['Dostupno', $counts['dostupno'], 'bg-emerald-500'],
            ['Rezervirano', $counts['rezervirano'], 'bg-amber-500'],
            ['Prodano', $counts['prodano'], 'bg-slate-400'],
        ] as [$label, $value, $dot])
            <div class="rounded-xl border border-line bg-white p-5 shadow-card">
                <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-ink-soft"><span class="h-2 w-2 rounded-full {{ $dot }}"></span>{{ $label }}</p>
                <p class="mt-2 text-3xl font-extrabold text-navy-900">{{ $value }}</p>
            </div>
        @endforeach
        <a href="{{ route('admin.inquiries.index') }}" wire:navigate class="rounded-xl border border-line bg-white p-5 shadow-card transition hover:border-brand">
            <p class="text-xs font-bold uppercase tracking-wider text-ink-soft">{{ __('Novi upiti') }}</p>
            <p class="mt-2 text-3xl font-extrabold {{ $unreadInquiries ? 'text-brand' : 'text-navy-900' }}">{{ $unreadInquiries }}</p>
        </a>
    </div>

    <section class="mb-12">
        <h3 class="mb-4 font-extrabold text-lg text-navy-900">{{ __('Objekti') }}</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($buildings as $building)
                <div wire:key="building-{{ $building->id }}" class="overflow-hidden rounded-xl border border-line bg-white shadow-card">
                    <a href="{{ route('admin.buildings.show', $building) }}" wire:navigate class="block aspect-[16/10] bg-slate-100">
                        @if ($building->facade_image)
                            <img src="{{ Storage::disk('public')->url($building->facade_image) }}" alt="{{ $building->name }}" class="h-full w-full object-cover">
                        @endif
                    </a>
                    <div class="p-4">
                        <a href="{{ route('admin.buildings.show', $building) }}" wire:navigate class="font-extrabold text-navy-900 hover:text-brand">{{ $building->name }}</a>
                        <p class="text-sm text-ink-soft">{{ $building->floors_count }} {{ __('kata') }} · {{ $building->units_count }} {{ __('jedinica') }}</p>
                        <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-sm">
                            <a href="{{ route('admin.buildings.zones', $building) }}" wire:navigate class="text-brand hover:underline">{{ __('Zone katova') }}</a>
                            <a href="{{ route('admin.buildings.edit', $building) }}" wire:navigate class="text-brand hover:underline">{{ __('Uredi') }}</a>
                            <button type="button" wire:click="deleteBuilding({{ $building->id }})" wire:confirm="{{ __('Obrisati objekat sa svim katovima i jedinicama?') }}" class="text-red-600 hover:underline">{{ __('Obriši') }}</button>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-ink-soft">{{ __('Još nema objekata.') }}</p>
            @endforelse
        </div>
    </section>

    <section>
        <div class="mb-4">
            <h3 class="font-extrabold text-lg text-navy-900">{{ __('Prodaja') }}</h3>
            <p class="text-sm text-ink-soft">{{ __('Status i cijena mijenjaju se izravno u tablici i odmah su vidljivi na javnoj stranici.') }}</p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-line bg-white shadow-card">
            <table class="min-w-full text-sm">
                <thead class="bg-mist text-left text-xs font-bold uppercase tracking-wider text-ink-soft">
                    <tr>
                        <th class="px-4 py-3">{{ __('Stan') }}</th>
                        <th class="px-4 py-3">{{ __('Objekat / kat') }}</th>
                        <th class="px-4 py-3">{{ __('Sobnost') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('Površina') }}</th>
                        <th class="px-4 py-3">{{ __('Status') }}</th>
                        <th class="px-4 py-3">{{ __('Cijena (€)') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($units as $unit)
                        <tr wire:key="sale-{{ $unit->id }}">
                            <td class="px-4 py-3"><a href="{{ route('admin.units.show', $unit) }}" wire:navigate class="font-bold text-navy-900 hover:text-brand">{{ $unit->code }}</a></td>
                            <td class="px-4 py-3 text-ink-soft">{{ $unit->building?->name }} · {{ $unit->floor?->label ?? '—' }}</td>
                            <td class="px-4 py-3 text-ink-soft">{{ $unit->roomLabel() ?? '—' }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ number_format((float) $unit->area_m2, 2, ',', '.') }} m²</td>
                            <td class="px-4 py-3">
                                <select wire:change="setStatus({{ $unit->id }}, $event.target.value)" aria-label="{{ __('Status stana') }} {{ $unit->code }}"
                                    @class([
                                        'rounded-md border-line py-1.5 pl-3 pr-8 text-sm font-semibold focus:border-brand focus:ring-brand',
                                        'text-emerald-700' => $unit->status === \App\Enums\UnitStatus::Dostupno,
                                        'text-amber-700' => $unit->status === \App\Enums\UnitStatus::Rezervirano,
                                        'text-slate-500' => $unit->status === \App\Enums\UnitStatus::Prodano,
                                    ])>
                                    @foreach (\App\Enums\UnitStatus::cases() as $status)
                                        <option value="{{ $status->value }}" @selected($unit->status === $status)>{{ $status->label() }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-4 py-3">
                                <input type="text" inputmode="decimal" value="{{ $unit->price !== null ? number_format((float) $unit->price, 0, ',', '.') : '' }}"
                                    placeholder="{{ __('na upit') }}" wire:change="setPrice({{ $unit->id }}, $event.target.value)"
                                    aria-label="{{ __('Cijena stana') }} {{ $unit->code }}"
                                    class="w-36 rounded-md border-line py-1.5 text-sm tabular-nums focus:border-brand focus:ring-brand">
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-ink-soft">{{ __('Još nema stanova.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
