<div class="operation-edit" data-operation>
    <div class="line-title"><strong>Operasi <span data-sequence>{{ $oi+1 }}</span></strong><button type="button" class="text-button" data-remove-op>Hapus operasi</button></div>
    @php($prefix="parts[$pi][operations][$oi]")
    <div class="fields op-fields">
        @include('tooling.partials.field',['key'=>'process','label'=>'Process Name','required'=>true])
        @include('tooling.partials.field',['key'=>'homeline','label'=>'Homeline'])
        <label>Status tooling<select name="{{ $prefix }}[condition]" data-key="condition">@foreach(['NEW','MODIF','COMMON'] as $condition)<option @selected(($item['condition']??'NEW')===$condition)>{{ $condition }}</option>@endforeach</select></label>
        @include('tooling.partials.field',['key'=>'op','label'=>'OP/ST'])
        @include('tooling.partials.field',['key'=>'detail','label'=>'Process Name tooling','required'=>true])
        @include('tooling.partials.field',['key'=>'tool','label'=>'Jenis tooling','required'=>true])
        @foreach(['dies'=>'Dies','jig'=>'Jig','cf'=>'CF'] as $key=>$label)
            @include('tooling.partials.field',['type'=>'number'])
        @endforeach
        @include('tooling.partials.field',['key'=>'tonnage','label'=>'Tonnage (T)','type'=>'number','step'=>'any'])
        @include('tooling.partials.field',['key'=>'height','label'=>'Die Height (DH)','type'=>'number','step'=>'any'])
        @include('tooling.partials.field',['key'=>'category','label'=>'Kategori'])
    </div>
</div>
