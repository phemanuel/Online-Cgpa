@extends('layouts.other-pages')

@section('pageTitle', 'Edit Student | OYSCOHEST E-Result Portal')
@section('heading', 'Edit Student')
@section('subtitle', 'Update a student’s name and academic programme.')
@section('headerCaption', 'Student Management')

@push('styles')
<style>
    .es-page { --es-green:#23643a; --es-burgundy:#641510; --es-gold:#d5aa43; --es-border:#e4ebe6; --es-muted:#67776d; color:#24352a }
    .es-page *, .es-page *::before, .es-page *::after { box-sizing:border-box }
    .es-page .es-top { display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:22px }
    .es-page .es-kicker { color:var(--es-green);font-weight:800;font-size:11px;text-transform:uppercase;letter-spacing:1.45px;display:block;margin-bottom:5px }
    .es-page .es-title { color:#1d3526;font-size:25px;line-height:1.3;font-weight:800;margin:0 }
    .es-page .es-subtitle { color:var(--es-muted);font-size:13px;margin:6px 0 0 }
    .es-page .es-btn { display:inline-flex;align-items:center;justify-content:center;gap:8px;border:1px solid var(--es-border);border-radius:9px;padding:11px 16px;background:#fff;color:#33463a;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer;transition:.15s }
    .es-page .es-btn:hover { border-color:var(--es-green);color:var(--es-green);text-decoration:none }
    .es-page .es-btn-primary { background:var(--es-green);color:white;border-color:var(--es-green);padding:12px 22px }
    .es-page .es-btn-primary:hover { background:#194d2c;color:white;border-color:#194d2c }
    .es-page .es-layout { display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:20px;align-items:start }
    .es-page .es-card { background:#fff;border:1px solid var(--es-border);border-radius:15px;box-shadow:0 6px 24px rgba(19,46,29,.035);overflow:hidden;margin-bottom:20px }
    .es-page .es-card-head { display:flex;align-items:center;gap:12px;padding:19px 23px;border-bottom:1px solid var(--es-border) }
    .es-page .es-head-icon { width:39px;height:39px;flex:none;display:grid;place-items:center;border-radius:10px;background:#edf5ef;color:var(--es-green);font-size:16px }
    .es-page .es-card-head h3 { margin:0;color:#233a2a;font-size:15px;font-weight:800 }
    .es-page .es-card-head p { margin:4px 0 0;color:var(--es-muted);font-size:12px }
    .es-page .es-card-body { padding:23px }
    .es-page .es-grid { display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px }
    .es-page .es-field { min-width:0 }
    .es-page .es-field.es-full { grid-column:1/-1 }
    .es-page .es-label { display:block;font-size:12px;font-weight:750;color:#33473a;margin-bottom:8px }
    .es-page .es-input { width:100%!important;max-width:none!important;display:block;height:45px;padding:10px 13px;border-radius:9px;border:1px solid #dce4df;background:white;color:#253a2d;text-align:left;font-size:13px;box-shadow:none }
    .es-page .es-input:focus { outline:0;border-color:var(--es-green);box-shadow:0 0 0 3px rgba(35,100,58,.1) }
    .es-page .es-input:disabled { background:#f4f7f5;color:#67776f;cursor:not-allowed }
    .es-page .es-help { color:var(--es-muted);font-size:11px;line-height:1.65;margin:6px 0 0 }
    .es-page .es-error { display:block;color:#b42318;font-size:11px;margin-top:6px }
    .es-page .es-invalid { border-color:#c43932 }
    .es-page .es-required { color:var(--es-burgundy) }
    .es-page .es-actions { padding:17px 23px;background:#fafcfb;border-top:1px solid var(--es-border);display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap }
    .es-page .es-alert { padding:12px 15px;border-radius:9px;font-size:13px;margin-bottom:17px }
    .es-page .es-success { background:#eaf6ed;border:1px solid #b7dfc3;color:#23643a }
    .es-page .es-danger { background:#fff0ee;border:1px solid #f3c1bc;color:#8a251b }
    .es-page .es-profile { padding:25px 22px;text-align:center }
    .es-page .es-avatar { display:grid;place-items:center;width:72px;height:72px;border-radius:17px;background:#eaf2ed;color:var(--es-green);font-size:27px;font-weight:800;margin:0 auto 14px }
    .es-page .es-profile h3 { font-size:16px;color:#24392b;font-weight:800;overflow-wrap:anywhere;margin:0 0 6px }
    .es-page .es-matric { font-size:12px;color:var(--es-muted);overflow-wrap:anywhere;margin:0 }
    .es-page .es-tag { display:inline-block;color:var(--es-green);background:#eaf5ec;border-radius:30px;padding:6px 12px;margin-top:13px;font-size:11px;font-weight:800 }
    .es-page .es-side-notes { padding:19px 22px;border-top:1px solid var(--es-border);background:#fdfdfc }
    .es-page .es-side-notes h4 { font-size:12px;font-weight:800;margin:0 0 9px;color:#324b37 }
    .es-page .es-side-notes p { font-size:12px;line-height:1.7;color:#68786d;margin:0 }
    @media(max-width:1050px) { .es-page .es-layout { grid-template-columns:minmax(0,1fr) } }
    @media(max-width:640px) { .es-page .es-grid { grid-template-columns:1fr } .es-page .es-card-body { padding:17px } .es-page .es-card-head { padding:16px } .es-page .es-actions { padding:16px } .es-page .es-title { font-size:21px } }
</style>
@endpush

@section('content')
<div class="es-page">
    <div class="es-top">
        <div>
            <span class="es-kicker">Administration / Student Management</span>
            <h2 class="es-title">Edit Student</h2>
            <p class="es-subtitle">Review and update the student's profile and enrolled programme.</p>
        </div>
        <a class="es-btn" href="{{ route('student') }}"><i class="fas fa-arrow-left"></i> Students List</a>
    </div>

    @if(session('success'))
        <div role="alert" class="es-alert es-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div role="alert" class="es-alert es-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div role="alert" class="es-alert es-danger">Please review the highlighted fields and try again.</div>
    @endif

    <form action="{{ route('edit-student.action', ['id' => $user->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="es-layout">
            <div>
                <div class="es-card">
                    <div class="es-card-head">
                        <div class="es-head-icon"><i class="fas fa-user-graduate"></i></div>
                        <div>
                            <h3>Student Information</h3>
                            <p>Matriculation details and student name.</p>
                        </div>
                    </div>
                    <div class="es-card-body">
                        <div class="es-grid">
                            <div class="es-field es-full">
                                <label for="matricNo" class="es-label">Matric Number</label>
                                <input id="matricNo" type="text" class="es-input" value="{{ $user->admission_no }}" disabled>
                                <p class="es-help">The matric number is locked and cannot be changed from this page.</p>
                                @error('matricNo')<span class="es-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="es-field es-full">
                                <label for="studentFullName" class="es-label">Full Name <span class="es-required">*</span></label>
                                <input id="studentFullName" type="text" class="es-input @error('studentFullName') es-invalid @enderror" name="studentFullName" value="{{ old('studentFullName', $user->student_full_name) }}" autocomplete="name" required>
                                @error('studentFullName')<span class="es-error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="es-card">
                    <div class="es-card-head">
                        <div class="es-head-icon"><i class="fas fa-book-reader"></i></div>
                        <div>
                            <h3>Academic Programme</h3>
                            <p>Manage the student's programme allocation.</p>
                        </div>
                    </div>
                    <div class="es-card-body">
                        <div class="es-field">
                            <label for="programme" class="es-label">Programme <span class="es-required">*</span></label>
                            <select name="programme" id="programme" class="es-input @error('programme') es-invalid @enderror" required>
                                @php
                                    $selectedProgramme = old('programme', $user->course);
                                    $programmeNames = $programmes->pluck('department')->filter()->unique();
                                @endphp
                                @if($selectedProgramme && !$programmeNames->contains($selectedProgramme))
                                    <option value="{{ $selectedProgramme }}" selected>{{ $selectedProgramme }}</option>
                                @endif
                                @foreach($programmeNames as $programmeName)
                                    <option value="{{ $programmeName }}" {{ $selectedProgramme == $programmeName ? 'selected' : '' }}>{{ $programmeName }}</option>
                                @endforeach
                            </select>
                            @error('programme')<span class="es-error">{{ $message }}</span>@enderror
                            <p class="es-help">Changing a student's programme can affect academic records. Confirm the correct programme before saving.</p>
                        </div>
                    </div>
                    <div class="es-actions">
                        <button type="reset" class="es-btn"><i class="fas fa-undo"></i> Reset</button>
                        <button type="submit" class="es-btn es-btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                    </div>
                </div>
            </div>

            <aside class="es-card" aria-label="Student profile summary">
                <div class="es-profile">
                    <div class="es-avatar"><i class="fas fa-user-graduate"></i></div>
                    <h3>{{ $user->student_full_name }}</h3>
                    <p class="es-matric">{{ $user->admission_no }}</p>
                    <span class="es-tag">Student Record</span>
                </div>
                <div class="es-side-notes">
                    <h4><i class="fas fa-info-circle"></i> Editing guidance</h4>
                    <p>Only the student's full name and programme are editable here. Confirm any programme transfer against the student's academic records before updating.</p>
                </div>
            </aside>
        </div>
    </form>
</div>
@endsection
