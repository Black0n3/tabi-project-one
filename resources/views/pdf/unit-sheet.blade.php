@php
    $sheet = config('project.sheet');
    $contact = config('project.contact');
    $m2 = fn (?float $n) => $n === null ? '—' : number_format($n, 2, ',', '.');
    $floor = $unit->floor?->label;
    // Sredina bijelog (srednjeg) stupca: 245pt + 322pt / 2.
    $planLeft = $plan ? round(406 - $plan['width'] / 2, 1) : 0;
    $planTop = $plan ? round(22 + (506 - $plan['height']) / 2, 1) : 0;
    $north = 'data:image/svg+xml;base64,'.base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40"><circle cx="20" cy="20" r="18" fill="none" stroke="#1E1714" stroke-width="1.6"/><path d="M20 2 L20 38 M7 17 L20 2 L33 17" fill="none" stroke="#1E1714" stroke-width="2.4"/></svg>');
@endphp
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="utf-8">
    <title>{{ $unit->building->name }} — stan {{ $unit->code }}</title>
    <style>
        @page { margin: 0; }
        body { margin: 0; font-family: 'DejaVu Sans', sans-serif; color: #1E1714; font-size: 8pt; line-height: 1.25; }
        div, img { position: absolute; }
        .panel { top: 0; height: 595pt; background: #ECE6DD; }
        .flow, .flow div { position: static; }
        .title { font-size: 18pt; font-weight: bold; line-height: 1; white-space: nowrap; }
        .rule { height: 1.2pt; background: #1E1714; }
        .heading { font-size: 10pt; font-weight: bold; }
        .right { text-align: right; }
        .muted { color: #6B605A; }
        .accent { color: #B5502F; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 1.4pt 5pt 2pt; text-align: left; vertical-align: top; line-height: 1.05; }
        th { background: #ffffff; font-weight: normal; padding-top: 3pt; padding-bottom: 4pt; }
        .rows td { border-bottom: 0.4pt solid #D6CCC0; }
        .num { width: 19pt; color: #6B605A; }
        .area { width: 54pt; text-align: right; white-space: nowrap; }
        .total td { background: #ffffff; font-weight: bold; font-size: 9pt; border: 0; padding-top: 4pt; padding-bottom: 4pt; }
        .box { background: #ffffff; padding: 4pt 5pt 5pt; margin-top: 10pt; text-transform: uppercase; }
        .summary { margin-top: 5pt; padding: 0 5pt; line-height: 1.35; }
        .key { width: 6pt; height: 6pt; background: #B5502F; }
    </style>
</head>
<body>
    {{-- Lijevi stupac: projekt i pozicija stana --}}
    <div class="panel" style="left: 0; width: 245pt;"></div>

    <div class="title" style="left: 22pt; top: 24pt;">{{ mb_strtoupper($unit->building->name) }}</div>
    <div class="rule" style="left: 22pt; top: 49pt; width: 201pt;"></div>
    <div class="title" style="left: 22pt; top: 56pt; color: #ffffff; line-height: 0.92; white-space: normal; width: 201pt;">
        {!! collect($sheet['subtitle'])->map(fn ($line) => e(mb_strtoupper($line)))->implode('<br>') !!}
    </div>

    @foreach ([[$facade, 'ulično pročelje', 108], [$yardFacade, 'dvorišno pročelje', 243]] as [$view, $side, $top])
        @if ($view)
            <div class="heading" style="left: 22pt; top: {{ $top }}pt;">Pozicija stana:</div>
            <div class="right" style="left: 123pt; top: {{ $top + 2 }}pt; width: 100pt;">{{ $side }}</div>
            <img src="{{ $view['src'] }}" style="left: {{ round(122.5 - $view['width'] / 2, 1) }}pt; top: {{ $top + 17 }}pt; width: {{ $view['width'] }}pt; height: {{ $view['height'] }}pt;">
        @endif
    @endforeach

    <div class="heading" style="left: 22pt; top: 389pt;">Pozicija stana:</div>
    <div class="right" style="left: 123pt; top: 391pt; width: 100pt;">{{ $site ? 'situacija' : mb_strtolower((string) $floor) }}</div>
    <div style="left: 22pt; top: 405pt; font-weight: bold;">Parkirališno mjesto:</div>
    <div class="right" style="left: 123pt; top: 405pt; width: 100pt;">{{ $sheet['parking'] }}</div>

    @if ($site)
        <img src="{{ $site['src'] }}" style="left: {{ round(122.5 - $site['width'] / 2, 1) }}pt; top: 424pt; width: {{ $site['width'] }}pt; height: {{ $site['height'] }}pt;">

        @php($legend = array_filter(['stan' => 1, 'dvorište' => $siteHasYard ? 0.5 : null, 'parkiralište' => 0.28]))
        @foreach (array_keys($legend) as $i => $label)
            <div class="key" style="left: {{ 22 + $i * 60 }}pt; top: 522pt; opacity: {{ $legend[$label] }};"></div>
            <div class="muted" style="left: {{ 31 + $i * 60 }}pt; top: 520pt; font-size: 7pt;">{{ $label }}</div>
        @endforeach
    @endif

    <div style="left: 22pt; top: 566pt;">{{ $sheet['investor'] }}</div>

    {{-- Srednji stupac: tlocrt --}}
    @if ($plan)
        <img src="{{ $plan['src'] }}" style="left: {{ $planLeft }}pt; top: {{ $planTop }}pt; width: {{ $plan['width'] }}pt; height: {{ $plan['height'] }}pt;">
        <img src="{{ $north }}" style="left: 265pt; top: 545pt; width: 24pt; height: 24pt;">
        <div class="muted" style="left: 293pt; top: 553pt; font-size: 7pt;">S</div>
        <div class="muted right" style="left: 397pt; top: 556pt; width: 150pt; font-size: 7pt;">Tlocrt stana {{ $unit->code }} · mjere u cm</div>
    @else
        <div class="muted" style="left: 245pt; top: 290pt; width: 322pt; text-align: center;">Tlocrt stana uskoro</div>
    @endif

    {{-- Desni stupac: površine --}}
    <div class="panel" style="left: 567pt; width: 275pt;"></div>

    <div class="title" style="left: 587pt; top: 24pt;">STAN {{ $unit->code }}</div>
    <div class="rule" style="left: 587pt; top: 49pt; width: 235pt;"></div>
    <div class="accent" style="left: 587pt; top: 58pt; font-size: 9pt;">{{ trim(($unit->roomLabel() ?? '').' stan') }} · {{ $m2($interior) }} m²</div>

    <div class="flow" style="position: absolute; left: 587pt; top: 92pt; width: 235pt;">
        @if ($rows)
            <div class="heading" style="margin-bottom: 8pt; font-size: 11pt;">POVRŠINE</div>
            <table class="rows">
                <tr>
                    <th class="num">Br.</th>
                    <th>Naziv prostorije</th>
                    <th class="area">m²</th>
                </tr>
                @foreach ($rows as $row)
                    <tr>
                        <td class="num">{{ $row['number'] }}</td>
                        <td>{{ $row['name'] }}</td>
                        <td class="area">{{ $m2($row['area']) }}</td>
                    </tr>
                @endforeach
                <tr class="total">
                    <td colspan="2"></td>
                    <td class="area">{{ $m2($total) }} m²</td>
                </tr>
            </table>
        @endif

        <div class="box">Ukupna <b>neto</b> površina:</div>
        <div class="summary">
            @if ($floor)
                Etaža: {{ mb_strtolower($floor) }}<br>
            @endif
            Ukupna <b>NETO</b> površina (interijer): {{ $m2($interior) }} m²<br>
            @if ($exterior > 0)
                Ukupna <b>NETO</b> površina (eksterijer): {{ $m2($exterior) }} m²<br>
            @endif
            @if ($yard)
                Ukupna površina dvorišta: {{ $m2($yard) }} m²<br>
            @endif
            @if ($unit->price)
                Cijena: {{ number_format((float) $unit->price, 0, ',', '.') }} €<br>
            @endif
            {{ $sheet['ceiling_height'] }}
        </div>
    </div>

    <div class="flow" style="position: absolute; left: 587pt; bottom: 38pt; width: 235pt; font-size: 6.5pt; line-height: 1.1;">
        <div style="font-weight: bold; margin-bottom: 3pt;">NAPOMENA:</div>
        @foreach ($sheet['notes'] as $note)
            <div style="margin-bottom: 2pt;">* {{ $note }}</div>
        @endforeach
    </div>

    @if ($contact['phone'] || $contact['email'])
        @if ($contact['phone'])
            <div style="left: 587pt; top: 566pt;">TEL: {{ $contact['phone'] }}</div>
        @endif
        @if ($contact['email'])
            <div class="right" style="left: 667pt; top: {{ $contact['phone'] ? 578 : 566 }}pt; width: 155pt;">{{ $contact['email'] }}</div>
        @endif
    @else
        <div style="left: 587pt; top: 566pt;">web: {{ preg_replace('#^https?://#', '', rtrim(route('home'), '/')) }}</div>
    @endif
</body>
</html>
