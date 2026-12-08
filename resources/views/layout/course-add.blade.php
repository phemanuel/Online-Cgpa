@extends('layouts.other-pages')
@section('pageTitle', 'Add Course | OYSCOHEST Result Portal')
@section('heading', 'Add Course')
@section('subtitle', 'Add a course to a specific academic session.')
@section('content')
<style>
.oys-add-course{max-width:920px;margin:0 auto 38px;color:#293d30}.oys-add-course *{box-sizing:border-box}.oys-add-course .ac-card{background:#fff;border:1px solid #dfe9e0;border-radius:15px;overflow:hidden;box-shadow:0 9px 30px #235c3310}.oys-add-course .ac-header{padding:22px 25px;background:#f4faf6;border-bottom:1px solid #dfe9e0}.oys-add-course .ac-header h2{font-size:20px;margin:0;color:#23643a}.oys-add-course .ac-body{padding:26px}.oys-add-course .ac-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}.oys-add-course label{display:block;font-size:12px;font-weight:750;margin-bottom:7px}.oys-add-course input{width:100%;min-height:46px;border:1px solid #d8e6da;border-radius:9px;padding:10px 12px;background:#fff}.oys-add-course input[readonly]{background:#f2f6f3}.oys-add-course .ac-wide{grid-column:1/-1}.oys-add-course .ac-error{color:#a32c25;font-size:12px}.oys-add-course .ac-actions{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:20px 26px;background:#fbfdfb;border-top:1px solid #dfe9e0}.oys-add-course .ac-btn{border:0;border-radius:9px;padding:12px 19px;background:#23643a;color:white;font-weight:700;text-decoration:none;cursor:pointer}.oys-add-course .ac-btn-light{background:#f0f5f1;color:#23643a}@media(max-width:650px){.oys-add-course .ac-grid{grid-template-columns:1fr}.oys-add-course .ac-wide{grid-column:auto}.oys-add-course .ac-actions{flex-wrap:wrap}}
</style>
<div class="oys-add-course"><div class="ac-card"><div class="ac-header"><h2>Add Course to {{ $acadSession }}</h2><p style="font-size:12px;margin:6px 0 0">New course will be created only for the selected programme, level, semester and academic session.</p></div>
@if(session('error'))<div class="alert alert-danger m-3">{{ session('error') }}</div>@endif
<form method="POST" action="{{ route('course-add.action') }}">@csrf
<div class="ac-body"><div class="ac-grid">
<div><label>Programme</label><input name="programme" value="{{ $programme }}" readonly></div>
<div><label>Academic Session</label><input name="acadSession" value="{{ $acadSession }}" readonly></div>
<div><label>Level</label><input name="stdLevel" value="{{ $studentLevel }}" readonly></div>
<div><label>Semester</label><input name="semester" value="{{ $semester }}" readonly></div>
<div class="ac-wide"><label for="title">Course Title</label><input id="title" name="courseTitle" value="{{ old('courseTitle') }}" required>@error('courseTitle')<span class="ac-error">{{ $message }}</span>@enderror</div>
<div><label for="code">Course Code</label><input id="code" name="courseCode" value="{{ old('courseCode') }}" required>@error('courseCode')<span class="ac-error">{{ $message }}</span>@enderror</div>
<div><label for="units">Course Units</label><input type="number" min="0" max="50" step="0.5" id="units" name="courseUnit" value="{{ old('courseUnit') }}" required>@error('courseUnit')<span class="ac-error">{{ $message }}</span>@enderror</div>
</div></div>
<div class="ac-actions"><a class="ac-btn ac-btn-light" href="{{ route('course-list',['programme'=>$programme,'stdLevel'=>$studentLevel,'semester'=>$semester,'acadSession'=>$acadSession]) }}">Back to Course List</a><button class="ac-btn" type="submit">Save Course</button></div>
</form></div></div>
@endsection
