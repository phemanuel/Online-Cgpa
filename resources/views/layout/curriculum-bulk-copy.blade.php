@extends('layouts.other-pages')
@section('pageTitle', 'Bulk Curriculum Copy | OYSCOHEST')
@section('heading', 'Bulk Curriculum Copy')
@section('subtitle', 'Superadmin review: 2023/2024 to 2026/2027')
@section('content')
<style>
.bc-page{max-width:1160px;margin:auto;color:#273b2d}.bc-card{background:#fff;border:1px solid #dce8df;border-radius:14px;padding:24px;margin-bottom:18px}.bc-table-wrap{overflow-x:auto}.bc-table{width:100%;border-collapse:collapse;font-size:13px}.bc-table th,.bc-table td{padding:12px;border-bottom:1px solid #e3eae5;text-align:left;vertical-align:top}.bc-table th{background:#eaf5ed;color:#205634}.bc-ok{color:#23643a;font-weight:700}.bc-warn{color:#8a322e;font-weight:700}.bc-btn{background:#23643a;border:0;color:white;padding:12px 19px;border-radius:9px;cursor:pointer;font-weight:700}.bc-input{padding:11px;border:1px solid #ccdcd0;border-radius:8px;max-width:230px;width:100%}.bc-alert{background:#edf8f0;padding:13px;border-radius:8px;margin-bottom:16px}.bc-note{font-size:13px;line-height:1.7;color:#5e6e62}
</style>
<div class="bc-page">
@if(session('success'))<div class="bc-alert">{{ session('success') }}</div>@endif
@if(session('error'))<div class="bc-alert" style="background:#fff0ee;color:#8a322e">{{ session('error') }}</div>@endif
@if($errors->any())<div class="bc-alert" style="background:#fff0ee;color:#8a322e">{{ $errors->first() }}</div>@endif
<div class="bc-card"><h3>Copy all available programmes</h3><p class="bc-note">Only programme curricula in 2023/2024 are considered. Existing 2026/2027 programmes, including published ones, are never overwritten. Identical duplicate source rows are omitted from the new curriculum. Different titles or units for the same code are flagged for review and their programme is skipped. Source records remain unchanged.</p>
<p class="bc-note"><strong>Source:</strong> 2023/2024 &nbsp; | &nbsp; <strong>Destination:</strong> 2026/2027 &nbsp; | &nbsp; <strong>New curricula:</strong> Draft</p>
<form method="POST" action="{{ route('curriculum.bulk.copy') }}" onsubmit="return confirm('Copy all eligible curricula to 2026/2027? This does not overwrite existing curricula.');">@csrf
<label for="confirmation"><strong>Type COPY 2026/2027 to confirm</strong></label><div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:10px"><input id="confirmation" name="confirmation" class="bc-input" required placeholder="COPY 2026/2027" autocomplete="off"><button type="submit" class="bc-btn">Copy Eligible Curricula</button></div></form></div>
<div class="bc-card"><h3>Programme-by-programme preview</h3>
<div class="bc-table-wrap"><table class="bc-table"><thead><tr><th>Programme</th><th>Source Rows</th><th>Unique</th><th>Identical Duplicates</th><th>Action</th></tr></thead><tbody>
@forelse($inventory as $item)
<tr><td><strong>{{ $item['programme'] }}</strong>@foreach($item['conflicts'] as $conflict)<div class="bc-warn" style="font-size:11px">{{ $conflict }}</div>@endforeach</td><td>{{ $item['source'] }}</td><td>{{ $item['unique'] }}</td><td>{{ $item['duplicates'] }}</td><td>@if($item['already_exists'])<span class="bc-warn">Skip — destination exists</span>@elseif(count($item['conflicts']))<span class="bc-warn">Skip — conflicting source records</span>@else<span class="bc-ok">Ready to copy</span>@endif</td></tr>
@empty <tr><td colspan="5">No source curricula found for 2023/2024.</td></tr> @endforelse
</tbody></table></div></div><a href="{{ route('course-setup') }}" style="color:#23643a;font-weight:700">Back to Curriculum Setup</a>
</div>
@endsection
