<div>
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-brand">{{ config('project.name') }}</p>
        <h2 class="mt-1 font-extrabold text-2xl tracking-tight text-navy-900">{{ __('Upiti') }}</h2>
        <p class="text-sm text-ink-soft">{{ __('Upiti poslani obrascem na javnoj stranici.') }}</p>
    </div>

    @if (session('status'))
        <div class="mb-6 rounded-md bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
    @endif

    <div class="space-y-3">
        @forelse ($inquiries as $inquiry)
            <article wire:key="inquiry-{{ $inquiry->id }}" @class([
                'rounded-xl border bg-white p-5 shadow-card',
                'border-brand/40' => ! $inquiry->read_at,
                'border-line' => $inquiry->read_at,
            ])>
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="flex items-center gap-2 font-extrabold text-navy-900">
                            @unless ($inquiry->read_at)<span class="h-2 w-2 rounded-full bg-brand" title="{{ __('Novo') }}"></span>@endunless
                            {{ $inquiry->name }}
                        </p>
                        <p class="text-sm text-ink-soft">
                            <a href="mailto:{{ $inquiry->email }}" class="text-brand hover:underline">{{ $inquiry->email }}</a>
                            @if ($inquiry->phone) · <a href="tel:{{ $inquiry->phone }}" class="text-brand hover:underline">{{ $inquiry->phone }}</a>@endif
                        </p>
                    </div>
                    <div class="text-right text-sm">
                        <p class="font-semibold text-navy-900">
                            @if ($inquiry->unit)
                                {{ __('Stan') }} <a href="{{ route('admin.units.show', $inquiry->unit) }}" wire:navigate class="text-brand hover:underline">{{ $inquiry->unit->code }}</a>
                                <span class="font-normal text-ink-soft">· {{ $inquiry->unit->building?->name }}</span>
                            @else
                                {{ __('Općeniti upit') }}
                            @endif
                        </p>
                        <p class="text-ink-faint">{{ $inquiry->created_at->format('d.m.Y. H:i') }}</p>
                    </div>
                </div>

                @if ($inquiry->message)
                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-ink">{{ $inquiry->message }}</p>
                @endif

                <div class="mt-4 flex gap-4 text-sm">
                    <button type="button" wire:click="toggleRead({{ $inquiry->id }})" class="text-brand hover:underline">
                        {{ $inquiry->read_at ? __('Označi kao novo') : __('Označi kao pročitano') }}
                    </button>
                    <button type="button" wire:click="delete({{ $inquiry->id }})" wire:confirm="{{ __('Obrisati ovaj upit?') }}" class="text-red-600 hover:underline">{{ __('Obriši') }}</button>
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-line bg-white p-10 text-center text-sm text-ink-soft shadow-card">{{ __('Još nema upita.') }}</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $inquiries->links() }}</div>
</div>
