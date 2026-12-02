@use('App\Domain\StudyCost\Display')
<div class="metric"><span>{{ $document['budget_label'] }}</span><strong>{{ Display::money($summary['target']) }}</strong></div>
<div class="metric"><span>Total quotation pemenang</span><strong>{{ Display::money($summary['award']->price) }}</strong></div>
<div class="metric saving"><span>Cost saving · {{ Display::percent($summary['award']->percent(), 1) }}</span><strong>{{ Display::money($summary['award']->gap()) }}</strong></div>
<div class="metric"><span>Kelompok dengan award lengkap</span><strong>{{ $summary['awarded'] }} <small>/ {{ count($document['parts']) }}</small></strong></div>
