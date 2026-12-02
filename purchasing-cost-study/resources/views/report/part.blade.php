@use('App\Domain\StudyCost\Display')
@php
    $offers = $part['offers'];
    $suppliers = $document['suppliers'];
    $before = collect($offers)->contains(fn($o) => trim($o['before'] ?? '') !== '');
    $after = collect($offers)->contains(fn($o) => trim($o['after'] ?? '') !== '');
    $rows = count($part['operations']) + 2 + (int) $before + (int) $after;
@endphp
<tbody class="part-block">
    @if($before)
        <tr>@include('report.identity')<td></td><td></td>
        @foreach($suppliers as $s)<td colspan="3" class="annotation">{{ $offers[$s['id']]['before'] ?? '' }}</td>@endforeach</tr>
    @endif
    @foreach($part['operations'] as $op)
        <tr>
        @if($loop->first && !$before) @include('report.identity') @endif
        <td class="description">{{ $op['description'] }}</td><td class="money">
            @if($op['target'] !== null){{ Display::money($op['target']) }}@endif
            @if($op['target_note'])<em>{{ $op['target_note'] }}</em>@endif</td>
        @foreach($suppliers as $s)
            @php($id = $s['id'])
            @php($status = $offers[$id]['status'] ?? 'quoted')
            @if($status !== 'quoted')
                @if($loop->parent->first)
                    <td colspan="3" rowspan="{{ count($part['operations']) + 2 }}" class="{{ $status === 'inactive' ? 'inactive' : 'included' }}">{{ $status === 'included' ? ($offers[$id]['note'] ?? '') : '' }}</td>
                @endif
            @else
                @php($line = $calculator->line($op, $id))
                <td class="money">{{ $line->price !== null ? Display::money($line->price) : '' }}</td>
                <td class="money">{{ $line->gap() !== null ? Display::money($line->gap()) : '' }}</td>
                <td class="rate">{{ $line->price !== null ? Display::percent($calculator->lineRate($op, $line)) : '' }}</td>
            @endif
        @endforeach</tr>
    @endforeach
    <tr class="subtotal"><th>TOTAL</th><td class="money">{{ Display::money($figures['target']) }}</td>
    @foreach($suppliers as $s)
        @if(($offers[$s['id']]['status'] ?? 'quoted') === 'quoted')
            @php($offer = $figures['offers'][$s['id']])
            <td class="money {{ $part['award'] === $s['id'] && $offer->complete ? 'winner' : '' }}">{{ Display::money($offer->price) }}</td>
            <td class="money">{{ Display::money($offer->gap()) }}</td><td>{{ Display::percent($offer->percent()) }}</td>
        @endif
    @endforeach</tr>
    <tr class="profit"><th>PROFIT</th><td></td>@foreach($suppliers as $s)
        @if(($offers[$s['id']]['status'] ?? 'quoted') === 'quoted')
            <td>{{ Display::percent($figures['offers'][$s['id']]->percent()) }}</td><td colspan="2">{{ $offers[$s['id']]['note'] ?? '' }}</td>
        @endif
    @endforeach</tr>
    @if($after)<tr><td></td><td></td>@foreach($suppliers as $s)<td colspan="3" class="annotation">{{ $offers[$s['id']]['after'] ?? '' }}</td>@endforeach</tr>@endif
</tbody>
