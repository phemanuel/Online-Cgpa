@extends('layouts.other-pages')

@section('pageTitle', 'Edit User | OYSCOHEST E-Result Portal')
@section('heading', 'Edit User')
@section('subtitle', 'Manage account information, access status and module permissions.')
@section('headerCaption', 'User Management')

@push('styles')
<style>
    .eu-page { --eu-green:#23643A; --eu-maroon:#641510; --eu-gold:#D5AA43; --eu-border:#e5e9e7; --eu-muted:#64716b; color:#233029; }
    .eu-page *, .eu-page *::before, .eu-page *::after {box-sizing:border-box}
    .eu-page .eu-top {display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:22px}
    .eu-page .eu-kicker {display:block;color:var(--eu-green);font-size:11px;text-transform:uppercase;letter-spacing:1.5px;font-weight:800;margin-bottom:5px}
    .eu-page .eu-title {font-size:25px;line-height:1.3;font-weight:800;color:#1c3025;margin:0}
    .eu-page .eu-subtitle {margin:5px 0 0;color:var(--eu-muted);font-size:13px}
    .eu-page .eu-links {display:flex;align-items:center;gap:9px;flex-wrap:wrap}
    .eu-page .eu-btn {border:1px solid var(--eu-border);background:white;border-radius:9px;color:#34443b;padding:10px 14px;display:inline-flex;gap:8px;align-items:center;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer;transition:.2s}
    .eu-page .eu-btn:hover {border-color:var(--eu-green);color:var(--eu-green);text-decoration:none}
    .eu-page .eu-btn-primary {background:var(--eu-green);color:#fff;border-color:var(--eu-green);padding:12px 24px}
    .eu-page .eu-btn-primary:hover {background:#194c2c;color:white;border-color:#194c2c}
    .eu-page .eu-layout {display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:20px;align-items:start}
    .eu-page .eu-card {background:#fff;border:1px solid var(--eu-border);border-radius:15px;box-shadow:0 6px 24px rgba(19,46,29,.035);overflow:hidden;margin-bottom:20px}
    .eu-page .eu-card-head {padding:18px 23px;border-bottom:1px solid var(--eu-border);display:flex;gap:12px;align-items:center}
    .eu-page .eu-head-icon {height:38px;width:38px;flex:none;display:grid;place-items:center;background:#edf5ef;color:var(--eu-green);border-radius:10px;font-size:16px}
    .eu-page .eu-card-head h3 {margin:0;color:#24362b;font-weight:800;font-size:15px}
    .eu-page .eu-card-head p {margin:3px 0 0;color:var(--eu-muted);font-size:12px}
    .eu-page .eu-card-body {padding:23px}
    .eu-page .eu-grid {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px 18px}
    .eu-page .eu-field {min-width:0}
    .eu-page .eu-field.full {grid-column:1/-1}
    .eu-page .eu-label {display:block;font-size:12px;font-weight:750;color:#33473a;margin-bottom:8px}
    .eu-page .eu-input {display:block;width:100%!important;max-width:none!important;height:43px;border:1px solid #dce4df;border-radius:9px;background:#fff;color:#253a2c;padding:10px 12px;box-shadow:none;font-size:13px;text-align:left}
    .eu-page .eu-input:focus {outline:0;border-color:var(--eu-green);box-shadow:0 0 0 3px rgba(35,100,58,.1)}
    .eu-page .eu-input[disabled] {background:#f5f7f6;color:#758079;cursor:not-allowed}
    .eu-page .eu-help {font-size:11px;color:var(--eu-muted);margin-top:6px;line-height:1.6}
    .eu-page .eu-error {display:block;color:#b42318;font-size:11px;margin-top:5px}
    .eu-page .eu-password {display:flex;align-items:stretch}
    .eu-page .eu-password .eu-input {border-radius:9px 0 0 9px}
    .eu-page .eu-show {border:1px solid #dce4df;border-left:0;background:#f7f9f8;color:var(--eu-green);border-radius:0 9px 9px 0;padding:0 13px;font-size:12px;font-weight:800;cursor:pointer}
    .eu-page .eu-alert {padding:12px 15px;border-radius:9px;font-size:13px;margin-bottom:17px}
    .eu-page .eu-alert-success {background:#eaf6ed;border:1px solid #b7dfc3;color:#23643A}
    .eu-page .eu-alert-error {background:#fff0ee;border:1px solid #f3c1bc;color:#8a251b}
    .eu-page .eu-group {padding:20px 23px;border-bottom:1px solid var(--eu-border)}
    .eu-page .eu-group:last-child {border-bottom:0}
    .eu-page .eu-group-top {display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px}
    .eu-page .eu-group-title {font-size:13px;font-weight:800;color:#284332;margin:0}
    .eu-page .eu-group-count {font-size:10px;color:#7b867e;background:#f2f5f3;border-radius:20px;padding:4px 9px}
    .eu-page .eu-permissions {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
    .eu-page .eu-permission {display:flex;align-items:center;gap:12px;border:1px solid #e5eae7;border-radius:10px;padding:12px;cursor:pointer;margin:0;min-width:0;transition:.15s}
    .eu-page .eu-permission:hover {border-color:#9bc5a9;background:#fbfdfa}
    .eu-page .eu-permission:has(input:checked) {border-color:#9fcab0;background:#f2f9f4}
    .eu-page .eu-permission input {height:17px;width:17px;flex:none;accent-color:var(--eu-green);margin:0}
    .eu-page .eu-permission i {width:18px;text-align:center;color:var(--eu-green);flex:none}
    .eu-page .eu-permission span {font-size:12px;font-weight:700;color:#3c4d42;line-height:1.4}
    .eu-page .eu-actions {padding:18px 23px;display:flex;justify-content:flex-end;align-items:center;gap:12px;background:#fafcfb;border-top:1px solid var(--eu-border)}
    .eu-page .eu-aside-profile {padding:24px;text-align:center}
    .eu-page .eu-avatar {display:grid;place-items:center;width:68px;height:68px;border-radius:16px;background:#eaf2ed;color:var(--eu-green);font-size:26px;margin:0 auto 12px;font-weight:800}
    .eu-page .eu-person {font-size:16px;font-weight:800;margin:0 0 4px;color:#24392b;overflow-wrap:anywhere}
    .eu-page .eu-person-email {font-size:12px;color:#78847d;overflow-wrap:anywhere;margin:0}
    .eu-page .eu-pill {display:inline-block;margin-top:14px;padding:5px 12px;border-radius:30px;font-size:11px;font-weight:800;background:#edf7f0;color:var(--eu-green)}
    .eu-page .eu-pill.inactive {background:#fff1ef;color:#9d302a}
    .eu-page .eu-aside-notes {padding:18px 22px;border-top:1px solid var(--eu-border);background:#fdfdfc}
    .eu-page .eu-aside-notes h4 {font-size:12px;margin:0 0 8px;font-weight:800;color:#324b37}
    .eu-page .eu-aside-notes p {font-size:12px;line-height:1.7;color:#68786d;margin:0}
    .eu-page .eu-required {color:var(--eu-maroon)}
    @media (max-width:1100px) {.eu-page .eu-layout {grid-template-columns:minmax(0,1fr)}}
    @media (max-width:640px) {.eu-page .eu-grid,.eu-page .eu-permissions {grid-template-columns:1fr}.eu-page .eu-card-body,.eu-page .eu-group {padding:17px}.eu-page .eu-card-head {padding:16px}.eu-page .eu-title {font-size:21px}.eu-page .eu-actions {padding:16px}}
</style>
@endpush

@section('content')
<div class="eu-page">
    <div class="eu-top">
        <div>
            <span class="eu-kicker">Administration / User Management</span>
            <h2 class="eu-title">Edit User</h2>
            <p class="eu-subtitle">Update account details and control access to portal modules.</p>
        </div>
        <div class="eu-links">
            <a href="{{ route('users') }}" class="eu-btn"><i class="fas fa-users"></i> Users List</a>
            <a href="{{ route('instructors') }}" class="eu-btn"><i class="fas fa-chalkboard-teacher"></i> Instructors List</a>
        </div>
    </div>

    @if(session('success'))
        <div class="eu-alert eu-alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="eu-alert eu-alert-error" role="alert">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="eu-alert eu-alert-error" role="alert">Please review the highlighted fields and try again.</div>
    @endif

    <form action="{{ route('edit-user.action', ['id' => $user->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="eu-layout">
            <div>
                <div class="eu-card">
                    <div class="eu-card-head">
                        <div class="eu-head-icon"><i class="fas fa-user-cog"></i></div>
                        <div><h3>Account Information</h3><p>Change account status, role and department.</p></div>
                    </div>
                    <div class="eu-card-body">
                        <div class="eu-grid">
                            <div class="eu-field">
                                <label for="user_status" class="eu-label">User Status <span class="eu-required">*</span></label>
                                <select name="user_status" id="user_status" class="eu-input" required>
                                    <option value="Active" {{ old('user_status', $user->user_status) == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ old('user_status', $user->user_status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('user_status')<span class="eu-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="eu-field">
                                <label for="userType" class="eu-label">User Type <span class="eu-required">*</span></label>
                                <select name="userType" id="userType" class="eu-input" required>
                                    @foreach(['Superadmin', 'Admin', 'Instructor', 'Student'] as $type)
                                        <option value="{{ $type }}" {{ old('userType', $user->user_type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                                    @endforeach
                                </select>
                                @error('userType')<span class="eu-error">{{ $message }}</span>@enderror
                            </div>
                            @if(in_array((int) $user->user_type_status, [2, 3], true))
                                <div class="eu-field full">
                                    <label for="department" class="eu-label">Department</label>
                                    <select name="department" id="department" class="eu-input">
                                        <option value="">Select department</option>
                                        @foreach($allDepartment as $d)
                                            <option value="{{ $d->dept_name }}" {{ old('department', $user->department) == $d->dept_name ? 'selected' : '' }}>{{ $d->dept_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('department')<span class="eu-error">{{ $message }}</span>@enderror
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="eu-card">
                    <div class="eu-card-head">
                        <div class="eu-head-icon"><i class="fas fa-address-card"></i></div>
                        <div><h3>Personal Information</h3><p>Manage the user's contact and identity details.</p></div>
                    </div>
                    <div class="eu-card-body">
                        <div class="eu-grid">
                            <div class="eu-field full">
                                <label for="email_display" class="eu-label">Email Address</label>
                                <input id="email_display" type="email" class="eu-input" value="{{ $user->email }}" disabled>
                                <input type="hidden" name="email" value="{{ $user->email }}">
                                <p class="eu-help">Email address cannot be edited from this page.</p>
                            </div>
                            <div class="eu-field">
                                <label for="last_name" class="eu-label">Last Name <span class="eu-required">*</span></label>
                                <input id="last_name" type="text" name="last_name" class="eu-input" value="{{ old('last_name', $user->last_name) }}" required>
                                @error('last_name')<span class="eu-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="eu-field">
                                <label for="first_name" class="eu-label">First Name <span class="eu-required">*</span></label>
                                <input id="first_name" type="text" name="first_name" class="eu-input" value="{{ old('first_name', $user->first_name) }}" required>
                                @error('first_name')<span class="eu-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="eu-field full">
                                <label for="phone_no" class="eu-label">Phone Number <span class="eu-required">*</span></label>
                                <input id="phone_no" type="tel" name="phone_no" class="eu-input" value="{{ old('phone_no', $user->phone_no) }}" required>
                                @error('phone_no')<span class="eu-error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="eu-card">
                    <div class="eu-card-head">
                        <div class="eu-head-icon"><i class="fas fa-lock"></i></div>
                        <div><h3>Password & Profile Picture</h3><p>Optional security and image updates.</p></div>
                    </div>
                    <div class="eu-card-body">
                        <div class="eu-grid">
                            <div class="eu-field">
                                <label for="password" class="eu-label">New Password</label>
                                <div class="eu-password"><input type="password" class="eu-input" name="password" id="password" autocomplete="new-password" minlength="8"><button class="eu-show toggle-password" type="button" data-target="password" aria-label="Show or hide password">Show</button></div>
                                <p class="eu-help">Minimum 8 characters. Leave blank to keep the existing password.</p>
                                @error('password')<span class="eu-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="eu-field">
                                <label for="password_confirmation" class="eu-label">Confirm New Password</label>
                                <div class="eu-password"><input type="password" class="eu-input" name="password_confirmation" id="password_confirmation" autocomplete="new-password"><button class="eu-show toggle-password" type="button" data-target="password_confirmation" aria-label="Show or hide confirmation password">Show</button></div>
                            </div>
                            <div class="eu-field full">
                                <label for="image" class="eu-label">Profile Picture</label>
                                <input id="image" type="file" name="image" class="eu-input" accept="image/*" style="height:auto;min-height:43px">
                                <p class="eu-help">Leave blank to retain the current profile picture.</p>
                                @error('image')<span class="eu-error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="eu-card">
                    <div class="eu-card-head">
                        <div class="eu-head-icon"><i class="fas fa-shield-alt"></i></div>
                        <div><h3>Module Permissions</h3><p>Select the modules and sub-modules this user may access.</p></div>
                    </div>
                    <div class="eu-group">
                        <div class="eu-group-top"><h4 class="eu-group-title">Core modules</h4><span class="eu-group-count">8 permissions</span></div>
                        <div class="eu-permissions">
                            <label class="eu-permission" for="classList">
                                <input type="checkbox" name="classList" id="classList" value="1" {{ old('classList', $user->class_list ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-list" aria-hidden="true"></i><span>Class List</span>
                            </label>
                            <label class="eu-permission" for="courseSetup">
                                <input type="checkbox" name="courseSetup" id="courseSetup" value="1" {{ old('courseSetup', $user->course_setup ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-book" aria-hidden="true"></i><span>Course Setup</span>
                            </label>
                            <label class="eu-permission" for="scoreSheet">
                                <input type="checkbox" name="scoreSheet" id="scoreSheet" value="1" {{ old('scoreSheet', $user->score_sheet ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-chart-bar" aria-hidden="true"></i><span>Score Sheet</span>
                            </label>
                            <label class="eu-permission" for="gradingSystem">
                                <input type="checkbox" name="gradingSystem" id="gradingSystem" value="1" {{ old('gradingSystem', $user->grading_system ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-ruler" aria-hidden="true"></i><span>Grading System</span>
                            </label>
                            <label class="eu-permission" for="transcript">
                                <input type="checkbox" name="transcript" id="transcript" value="1" {{ old('transcript', $user->transcript ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-file-signature" aria-hidden="true"></i><span>Transcript Requests</span>
                            </label>
                            <label class="eu-permission" for="hodSetup">
                                <input type="checkbox" name="hodSetup" id="hodSetup" value="1" {{ old('hodSetup', $user->hod_setup ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-user-tie" aria-hidden="true"></i><span>HOD Setup</span>
                            </label>
                            <label class="eu-permission" for="result">
                                <input type="checkbox" name="result" id="result" value="1" {{ old('result', $user->result ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-clipboard-check" aria-hidden="true"></i><span>Result Module</span>
                            </label>
                            <label class="eu-permission" for="accessSetup">
                                <input type="checkbox" name="accessSetup" id="accessSetup" value="1" {{ old('accessSetup', $user->access_setup ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-unlock" aria-hidden="true"></i><span>Access Setup</span>
                            </label>
                        </div>
                    </div>
                    <div class="eu-group">
                        <div class="eu-group-top"><h4 class="eu-group-title">Result management</h4><span class="eu-group-count">6 permissions</span></div>
                        <div class="eu-permissions">
                            <label class="eu-permission" for="resultEntry">
                                <input type="checkbox" name="resultEntry" id="resultEntry" value="1" {{ old('resultEntry', $user->result_entry ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-keyboard" aria-hidden="true"></i><span>Result Entry</span>
                            </label>
                            <label class="eu-permission" for="resultCompute">
                                <input type="checkbox" name="resultCompute" id="resultCompute" value="1" {{ old('resultCompute', $user->result_compute ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-calculator" aria-hidden="true"></i><span>Result Computation</span>
                            </label>
                            <label class="eu-permission" for="semesterResult">
                                <input type="checkbox" name="semesterResult" id="semesterResult" value="1" {{ old('semesterResult', $user->semester_result ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-clipboard" aria-hidden="true"></i><span>Semester Result</span>
                            </label>
                            <label class="eu-permission" for="semesterSummary">
                                <input type="checkbox" name="semesterSummary" id="semesterSummary" value="1" {{ old('semesterSummary', $user->semester_summary ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-chart-line" aria-hidden="true"></i><span>Semester Result Summary</span>
                            </label>
                            <label class="eu-permission" for="cgpaSummary">
                                <input type="checkbox" name="cgpaSummary" id="cgpaSummary" value="1" {{ old('cgpaSummary', $user->cgpa_summary ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-graduation-cap" aria-hidden="true"></i><span>CGPA Summary</span>
                            </label>
                            <label class="eu-permission" for="studentTranscript">
                                <input type="checkbox" name="studentTranscript" id="studentTranscript" value="1" {{ old('studentTranscript', $user->student_transcript ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-file-alt" aria-hidden="true"></i><span>Student Transcript</span>
                            </label>
                        </div>
                    </div>
                    <div class="eu-group">
                        <div class="eu-group-top"><h4 class="eu-group-title">People & records</h4><span class="eu-group-count">6 permissions</span></div>
                        <div class="eu-permissions">
                            <label class="eu-permission" for="admins">
                                <input type="checkbox" name="admins" id="admins" value="1" {{ old('admins', $user->admins ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-user-shield" aria-hidden="true"></i><span>Admins</span>
                            </label>
                            <label class="eu-permission" for="instructors">
                                <input type="checkbox" name="instructors" id="instructors" value="1" {{ old('instructors', $user->instructors ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-chalkboard-teacher" aria-hidden="true"></i><span>Instructors</span>
                            </label>
                            <label class="eu-permission" for="students">
                                <input type="checkbox" name="students" id="students" value="1" {{ old('students', $user->students ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-users" aria-hidden="true"></i><span>Students</span>
                            </label>
                            <label class="eu-permission" for="student">
                                <input type="checkbox" name="student" id="student" value="1" {{ old('student', $user->student ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-user-graduate" aria-hidden="true"></i><span>Student Module</span>
                            </label>
                            <label class="eu-permission" for="studentRegistration">
                                <input type="checkbox" name="studentRegistration" id="studentRegistration" value="1" {{ old('studentRegistration', $user->student_registration ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-user-plus" aria-hidden="true"></i><span>Student Registration</span>
                            </label>
                            <label class="eu-permission" for="studentMigration">
                                <input type="checkbox" name="studentMigration" id="studentMigration" value="1" {{ old('studentMigration', $user->student_migration ? 1 : 0) ? 'checked' : '' }}>
                                <i class="fas fa-exchange-alt" aria-hidden="true"></i><span>Student Migration</span>
                            </label>
                        </div>
                    </div>
                    <div class="eu-actions">
                        <a href="{{ route('users') }}" class="eu-btn">Cancel</a>
                        <button type="submit" class="eu-btn eu-btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                    </div>
                </div>
            </div>

            <aside>
                <div class="eu-card">
                    <div class="eu-aside-profile">
                        <div class="eu-avatar"><i class="fas fa-user"></i></div>
                        <h3 class="eu-person">{{ trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) }}</h3>
                        <p class="eu-person-email">{{ $user->email }}</p>
                        <span class="eu-pill {{ $user->user_status == 'Active' ? '' : 'inactive' }}">{{ $user->user_status }}</span>
                    </div>
                    <div class="eu-aside-notes">
                        <h4><i class="fas fa-info-circle"></i> Before saving</h4>
                        <p>Review the account type and permissions carefully. Changes to administrative privileges may affect the user's access across the portal.</p>
                    </div>
                </div>
            </aside>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    document.querySelectorAll('.eu-page .toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.getAttribute('data-target'));
            if (!input) return;
            var visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.textContent = visible ? 'Hide' : 'Show';
        });
    });
})();
</script>
@endpush
