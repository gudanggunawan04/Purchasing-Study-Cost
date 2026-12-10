<label>{{ $label }}<input name="{{ $prefix }}[{{ $key }}]" data-key="{{ $key }}" value="{{ $item[$key] ?? '' }}"
    type="{{ $type ?? 'text' }}" @required($required ?? false)
    @if(($type ?? 'text')==='number') min="0" step="{{ $step ?? '1' }}" @else maxlength="{{ $limit ?? 100 }}" @endif></label>
