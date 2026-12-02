@use('App\Domain\StudyCost\Display')
<td rowspan="{{ $rows }}" class="no">{{ $index + 1 }}</td>
<td rowspan="{{ $rows }}" class="part-text">{{ $part['numbers'] }}</td>
<td rowspan="{{ $rows }}" class="part-text">{{ $part['name'] }}@if($part['image'])<img src="{{ Display::image($part['image']) }}" alt="Foto part {{ $index + 1 }}">@endif</td>
