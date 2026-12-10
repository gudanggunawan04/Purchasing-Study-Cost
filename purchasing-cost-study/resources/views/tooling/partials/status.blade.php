<span @class(['status','done'=>$offer->submitted_at,'draft'=>!$offer->submitted_at && $offer->revision])>{{ $offer->status() }}</span>
