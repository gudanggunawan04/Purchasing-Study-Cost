<section class="panel part-edit" data-part>
    <div class="section-head"><h2>Part <span data-part-number>{{ $pi+1 }}</span></h2><button class="text-button" type="button" data-remove-part>Hapus part</button></div>
    @php($prefix="parts[$pi]")
    <div class="fields">
        <label>Status part<select name="{{ $prefix }}[kind]" data-key="kind">@foreach(['NEW PART','COMMON PART','MODIFY PART'] as $kind)<option @selected(($part['kind']??'NEW PART')===$kind)>{{ $kind }}</option>@endforeach</select></label>
        @include('tooling.partials.field',['item'=>$part,'key'=>'number','label'=>'Part No.','required'=>true])
        @include('tooling.partials.field',['item'=>$part,'key'=>'name','label'=>'Part Name','required'=>true,'limit'=>160])
        @include('tooling.partials.field',['item'=>$part,'key'=>'material','label'=>'Material Spec'])
        @include('tooling.partials.field',['item'=>$part,'key'=>'thickness','label'=>'Thickness','type'=>'number','step'=>'any'])
    </div>
    <div data-operations>@foreach($part['operations'] as $oi=>$item)@include('tooling.partials.operation-form')@endforeach</div>
    <button type="button" data-add-op>+ Tambah operasi</button>
</section>
