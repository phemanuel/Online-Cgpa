<?php

namespace App\Http\Controllers;
use App\Models\CourseStudyAll;
use App\Models\StudentLevel;
use App\Models\StudentAdmission;
use App\Models\Course;
use App\Models\CourseStudy;
use App\Models\Department;
use App\Models\hod;
use App\Models\User;
use App\Models\Instructor;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File; 
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    //

    /** Course setup is an administrative action; instructor viewing stays read-only. */
    private function ensureCurriculumManager(): void
    {
        $user = auth()->user();
        abort_unless($user && in_array((int) $user->user_type_status, [1, 2], true)
            && (int) $user->course_setup === 1, 403, 'You cannot manage course curricula.');
    }

    /** The application stores academic sessions as YYYY/YYYY+1 strings. */
    private function validAcademicSession(string $session): bool
    {
        if (!preg_match('/^(20\d{2})\/(20\d{2})$/', $session, $parts)) {
            return false;
        }
        return (int) $parts[2] === ((int) $parts[1] + 1);
    }

    private function curriculumRedirect(Course $course): array
    {
        return [
            'programme' => $course->course,
            'stdLevel' => $course->level,
            'semester' => $course->semester,
            'acadSession' => $course->session1,
        ];
    }

    /** Prevent duplicate course codes within ONE curriculum scope. */
    private function courseCodeExists(string $programme, string $level, string $semester, string $session, string $code, ?int $exceptId = null): bool
    {
        return Course::query()
            ->where('course', $programme)
            ->where('level', $level)
            ->where('semester', $semester)
            ->where('session1', $session)
            ->whereRaw('UPPER(TRIM(course_code)) = ?', [strtoupper(trim($code))])
            ->when($exceptId, fn ($q) => $q->where('id', '!=', $exceptId))
            ->exists();
    }

    /** Corrections to published curricula are restricted to superadmins. */
    private function ensureCurriculumCorrectionAdmin(): void
    {
        $this->ensureCurriculumManager();
        abort_unless((int) auth()->user()->user_type_status === 1, 403, 'Only a superadmin may unlock or republish a curriculum correction.');
    }

    private function curriculumStatus(string $programme, string $session): string
    {
        return DB::table('curriculum_session_states')
            ->where('programme', $programme)->where('session1', $session)
            ->value('status') ?? 'legacy';
    }

    private function logCurriculumChange(string $programme, string $session, string $event, ?int $courseId, array $before = [], array $after = [], ?string $reason = null): void
    {
        DB::table('curriculum_change_logs')->insert([
            'programme' => $programme,
            'session1' => $session,
            'course_id' => $courseId,
            'event' => $event,
            'reason' => $reason,
            'before_data' => $before ? json_encode($before) : null,
            'after_data' => $after ? json_encode($after) : null,
            'user_id' => auth()->id(),
            'created_at' => now(),
        ]);
    }

    /**
     * Score tables do not yet identify an academic curriculum session reliably.
     * Therefore even an apparently unrelated admission cohort must be treated as
     * potentially affected by structural curriculum edits.
     */
    private function resultsMayUseCurriculum(string $programme, ?string $level = null, ?string $semester = null): bool
    {
        foreach (['results', 'result_computes'] as $table) {
            $query = DB::table($table)->where('course', $programme);
            if ($level !== null) $query->where('class', $level);
            if ($semester !== null) $query->where('semester', $semester);
            if ($query->exists()) return true;
        }
        return false;
    }

    private function ensureStructuralChangeSafe(string $programme, string $level, string $semester): void
    {
        if ($this->resultsMayUseCurriculum($programme, $level, $semester)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'curriculum' => 'Existing result records may depend on this programme, level and semester. Course additions, removals, code changes and unit changes are blocked pending a result-impact review. Course title spelling corrections are allowed during an authorised correction.',
            ]);
        }
    }

    /** Used for POST endpoints; locked sessions cannot be modified by forged requests. */
    private function ensureCurriculumWritable(string $programme, string $session): void
    {
        $status = $this->curriculumStatus($programme, $session);
        if ($status === 'published') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'curriculum' => 'This curriculum is published. A superadmin must unlock it before correction.',
            ]);
        }
        if ($status === 'correction') $this->ensureCurriculumCorrectionAdmin();
    }

    public function curriculumUnlock(Request $request)
    {
        $this->ensureCurriculumCorrectionAdmin();
        $data = $request->validate([
            'programme' => 'required|string|max:255',
            'acadSession' => 'required|string|max:9',
            'reason' => 'required|string|min:10|max:1000',
        ]);
        if (!$this->validAcademicSession($data['acadSession'])) {
            return back()->withErrors(['acadSession' => 'Invalid academic session.']);
        }
        $changed = DB::transaction(function () use ($data) {
            $row = DB::table('curriculum_session_states')
                ->where('programme', $data['programme'])
                ->where('session1', $data['acadSession'])
                ->lockForUpdate()->first();
            if (!$row || $row->status !== 'published') return false;
            DB::table('curriculum_session_states')->where('id', $row->id)
                ->update(['status' => 'correction', 'updated_at' => now()]);
            $this->logCurriculumChange($data['programme'], $data['acadSession'], 'unlock', null,
                ['status' => 'published'], ['status' => 'correction'], trim($data['reason']));
            return true;
        }, 3);
        return back()->with($changed ? 'success' : 'error', $changed
            ? 'Curriculum unlocked for controlled correction. Republish when finished.'
            : 'Only a published curriculum can be unlocked.');
    }

    public function curriculumRepublish(Request $request)
    {
        $this->ensureCurriculumCorrectionAdmin();
        $data = $request->validate([
            'programme' => 'required|string|max:255',
            'acadSession' => 'required|string|max:9',
            'reason' => 'required|string|min:10|max:1000',
        ]);
        $changed = DB::transaction(function () use ($data) {
            $row = DB::table('curriculum_session_states')
                ->where('programme', $data['programme'])
                ->where('session1', $data['acadSession'])
                ->lockForUpdate()->first();
            if (!$row || $row->status !== 'correction') return false;
            if (!Course::where('course', $data['programme'])->where('session1', $data['acadSession'])->exists()) return false;
            DB::table('curriculum_session_states')->where('id', $row->id)
                ->update(['status' => 'published', 'updated_at' => now()]);
            $this->logCurriculumChange($data['programme'], $data['acadSession'], 'republish', null,
                ['status' => 'correction'], ['status' => 'published'], trim($data['reason']));
            return true;
        }, 3);
        return back()->with($changed ? 'success' : 'error', $changed
            ? 'Curriculum corrections saved and curriculum republished.'
            : 'Republishing requires a curriculum that is currently unlocked for correction and contains courses.');
    }

    public function courseSetup()
    {
        $user = auth()->user();
        abort_unless($user && (int) $user->course_setup === 1, 403);
        if ((int) $user->user_type_status === 3) {
            $assignedCourse = Instructor::where('instructor_id', $user->id)->paginate(10);
            return view('layout.course-list-view-instructor', compact('assignedCourse'));
        }
        $this->ensureCurriculumManager();
        $allLevel = StudentLevel::all();
        $department = Department::all();
        $programmes = CourseStudyAll::orderBy('department', 'asc')->get();
        $availableSessions = Course::whereNotNull('session1')->where('session1', '!=', '')
            ->distinct()->orderBy('session1', 'desc')->pluck('session1');
        return view('layout.course', compact('allLevel', 'programmes', 'department', 'availableSessions'));
    }

    public function courseList(Request $request)
    {
        $this->ensureCurriculumManager();
        $data = $request->validate([
            'programme' => 'required|string|max:255',
            'stdLevel' => 'required|string|max:30',
            'semester' => 'required|in:FIRST,SECOND',
            'acadSession' => ['required', 'regex:/^20\d{2}\/20\d{2}$/'],
        ]);
        if (!$this->validAcademicSession($data['acadSession'])) {
            return back()->withErrors(['acadSession' => 'Select a valid consecutive academic session.'])->withInput();
        }
        $courses = Course::where('semester', $data['semester'])
            ->where('course', $data['programme'])
            ->where('level', $data['stdLevel'])
            ->where('session1', $data['acadSession'])
            ->with('instructor')->orderBy('course_title')->get();
        return view('layout.course-list-view', [
            'courses' => $courses,
            'studentLevel' => $data['stdLevel'],
            'programme' => $data['programme'],
            'semester' => $data['semester'],
            'acadSession' => $data['acadSession'],
            'curriculumStatus' => DB::table('curriculum_session_states')
                ->where('programme', $data['programme'])
                ->where('session1', $data['acadSession'])->value('status') ?? 'legacy',
        ]);
    }

    public function courseAdd(Request $request)
    {
        $this->ensureCurriculumManager();
        $data = $request->validate([
            'programme' => 'required|string',
            'studentLevel' => 'required|string',
            'semester' => 'required|in:FIRST,SECOND',
            'acadSession' => 'required|string',
        ]);
        if (!$this->validAcademicSession($data['acadSession'])) {
            return back()->with('error', 'Invalid academic session.');
        }
        $programme = $data['programme'];
        $studentLevel = $data['studentLevel'];
        $semester = $data['semester'];
        $acadSession = $data['acadSession'];
        return view('layout.course-add', compact('programme', 'studentLevel', 'semester', 'acadSession'));
    }

    public function courseAddAction(Request $request)
    {
        $this->ensureCurriculumManager();
        $data = $request->validate([
            'programme' => 'required|string|max:255',
            'stdLevel' => 'required|string|max:30',
            'semester' => 'required|in:FIRST,SECOND',
            'acadSession' => 'required|string|max:9',
            'courseTitle' => 'required|string|max:255',
            'courseCode' => 'required|string|max:50',
            'courseUnit' => 'required|numeric|min:0|max:50',
        ]);
        if (!$this->validAcademicSession($data['acadSession'])) {
            return back()->withErrors(['acadSession' => 'Invalid academic session.'])->withInput();
        }
        $data['courseCode'] = strtoupper(trim($data['courseCode']));
        if ($this->courseCodeExists($data['programme'], $data['stdLevel'], $data['semester'], $data['acadSession'], $data['courseCode'])) {
            return back()->withErrors(['courseCode' => 'This course code already exists for the selected programme, level, semester and session.'])->withInput();
        }
        $this->ensureCurriculumWritable($data['programme'], $data['acadSession']);
        $this->ensureStructuralChangeSafe($data['programme'], $data['stdLevel'], $data['semester']);
        // A new manual session is also a draft. Existing legacy sessions are left untouched.
        if (!Course::where('course', $data['programme'])->where('session1', $data['acadSession'])->exists()) {
            DB::table('curriculum_session_states')->insertOrIgnore([
                'programme' => $data['programme'], 'session1' => $data['acadSession'],
                'status' => 'draft', 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $course = new Course();
        $course->course_title = trim($data['courseTitle']);
        $course->course_code = $data['courseCode'];
        $course->course_unit = $data['courseUnit'];
        $course->course = $data['programme'];
        $course->level = $data['stdLevel'];
        $course->semester = $data['semester'];
        $course->session1 = $data['acadSession'];
        DB::transaction(function () use ($course) {
            $course->save();
            $this->logCurriculumChange($course->course, $course->session1, 'course_added', (int) $course->id, [], $course->only(['course_code', 'course_title', 'course_unit', 'level', 'semester']));
        });
        return redirect()->route('course-list', $this->curriculumRedirect($course))
            ->with('success', 'Course added to the '.$data['acadSession'].' curriculum.');
    }

    /** New-session curricula stay editable until explicitly published. */
    private function curriculumIsDraft(string $programme, string $session): bool
    {
        return DB::table('curriculum_session_states')
            ->where('programme', $programme)->where('session1', $session)
            ->where('status', 'draft')->exists();
    }

    private function curriculumIsPublished(string $programme, string $session): bool
    {
        return DB::table('curriculum_session_states')
            ->where('programme', $programme)->where('session1', $session)
            ->where('status', 'published')->exists();
    }

    private function requireEditableCurriculum(Course $course): void
    {
        $this->ensureCurriculumWritable($course->course, $course->session1);
        if ($this->curriculumStatus($course->course, $course->session1) === 'legacy'
            && $this->courseHasRecordedResults($course)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'curriculum' => 'Historical course records referenced in results cannot be modified directly. Copy the curriculum to a new session.',
            ]);
        }
    }

    /** Conservative historical guard: score tables currently have no curriculum-row FK. */
    private function courseHasRecordedResults(Course $course): bool
    {
        return DB::table('results')
            ->where('course', $course->course)
            ->where('class', $course->level)
            ->where('semester', $course->semester)
            ->where(function ($query) use ($course) {
                for ($i = 1; $i <= 50; $i++) {
                    $query->orWhere('ctitle'.$i, $course->course_code);
                }
            })->exists();
    }

    public function courseDelete($id)
    {
        $this->ensureCurriculumManager();
        $course = Course::findOrFail($id);
        if (Instructor::where('course_id', $course->id)->exists()) {
            return back()->with('error', 'Remove the instructor assignment before deleting this course.');
        }
        // NOTE: Result history is stored under admission year, not the curriculum's academic session.
        // Deletion of an item used by a result cannot be automatically proven safe until result
        // generation is migrated to curriculum-session references. Make the rule conservative.
        $this->requireEditableCurriculum($course);
        $this->ensureStructuralChangeSafe($course->course, $course->level, $course->semester);
        $params = $this->curriculumRedirect($course);
        DB::transaction(function () use ($course) {
            $before = $course->only(['course_code', 'course_title', 'course_unit', 'level', 'semester']);
            $this->logCurriculumChange($course->course, $course->session1, 'course_deleted', (int) $course->id, $before);
            $course->delete();
        });
        return redirect()->route('course-list', $params)->with('success', 'Course deleted.');
    }

    public function courseEdit($id)
    {
        $this->ensureCurriculumManager();
        $course = Course::findOrFail($id);
        $this->requireEditableCurriculum($course);
        return view('layout.course-edit', compact('course'));
    }

    public function courseEditAction(Request $request, $id)
    {
        $this->ensureCurriculumManager();
        $course = Course::findOrFail($id);
        $data = $request->validate([
            'courseTitle' => 'required|string|max:255',
            'courseCode' => 'required|string|max:50',
            'courseUnit' => 'required|numeric|min:0|max:50',
        ]);
        $code = strtoupper(trim($data['courseCode']));
        if ($this->courseCodeExists($course->course, $course->level, $course->semester, $course->session1, $code, (int) $course->id)) {
            return back()->withErrors(['courseCode' => 'Course code already exists in this curriculum.'])->withInput();
        }
        $this->requireEditableCurriculum($course);
        $structureChanged = $code !== strtoupper(trim((string) $course->course_code))
            || (float) $data['courseUnit'] !== (float) $course->course_unit;
        if ($structureChanged) {
            $this->ensureStructuralChangeSafe($course->course, $course->level, $course->semester);
        }
        $before = $course->only(['course_code', 'course_title', 'course_unit', 'level', 'semester']);
        $course->course_title = trim($data['courseTitle']);
        $course->course_code = $code;
        $course->course_unit = $data['courseUnit'];
        // Placement fields stay immutable, including during correction.
        if ($course->isDirty()) {
            DB::transaction(function () use ($course, $before) {
                $course->save();
                $this->logCurriculumChange($course->course, $course->session1, 'course_edited', (int) $course->id,
                    $before, $course->only(['course_code', 'course_title', 'course_unit', 'level', 'semester']));
            });
        }
        return redirect()->route('course-list', $this->curriculumRedirect($course))
            ->with('success', 'Course updated in the '.$course->session1.' curriculum.');
    }


    /**
     * Preflight inventory for a non-destructive all-programme copy.
     * Duplicate rows with identical course definitions are collapsed in the copy only.
     * Conflicting definitions are never resolved automatically.
     */
    private function bulkCurriculumInventory(): array
    {
        $source = '2023/2024';
        $target = '2026/2027';
        $courses = Course::where('session1', $source)->orderBy('id')->get();
        $groups = $courses->groupBy(fn ($course) => trim((string) $course->course));
        $inventory = [];
        foreach ($groups as $programme => $rows) {
            $distinct = [];
            $duplicateCount = 0;
            $conflicts = [];
            foreach ($rows as $course) {
                $level = strtoupper(trim((string) $course->level));
                $semester = strtoupper(trim((string) $course->semester));
                $code = strtoupper(preg_replace('/\\s+/', '', trim((string) $course->course_code)));
                $key = $level . '|' . $semester . '|' . $code;
                if ($level === '' || $semester === '' || $code === '') {
                    $conflicts[] = 'Invalid level, semester or code (ID '.$course->id.')';
                    continue;
                }
                if (!isset($distinct[$key])) {
                    $distinct[$key] = $course;
                    continue;
                }
                $original = $distinct[$key];
                $sameTitle = mb_strtolower(trim((string) $original->course_title)) === mb_strtolower(trim((string) $course->course_title));
                $sameUnit = abs((float) $original->course_unit - (float) $course->course_unit) < 0.00001;
                if (!$sameTitle || !$sameUnit) {
                    $conflicts[] = $level.' '.$semester.' '.$code.' (IDs '.$original->id.' and '.$course->id.': title/unit mismatch)';
                } else {
                    $duplicateCount++;
                }
            }
            $hasTarget = Course::where('course', $programme)->where('session1', $target)->exists();
            $hasState = DB::table('curriculum_session_states')->where('programme', $programme)->where('session1', $target)->exists();
            $inventory[] = [
                'programme' => $programme,
                'source' => $rows->count(),
                'unique' => count($distinct),
                'duplicates' => $duplicateCount,
                'conflicts' => $conflicts,
                'already_exists' => $hasTarget || $hasState,
                'courses' => array_values($distinct),
            ];
        }
        usort($inventory, fn ($a, $b) => strcasecmp($a['programme'], $b['programme']));
        return $inventory;
    }

    public function bulkCurriculumPreview()
    {
        $this->ensureCurriculumCorrectionAdmin();
        $inventory = $this->bulkCurriculumInventory();
        return view('layout.curriculum-bulk-copy', compact('inventory'));
    }

    public function bulkCurriculumCopy(Request $request)
    {
        $this->ensureCurriculumCorrectionAdmin();
        $request->validate(['confirmation' => 'required|in:COPY 2026/2027']);
        $source = '2023/2024';
        $target = '2026/2027';

        // A single transaction means unexpected errors do not leave partial bulk copies.
        try {
            $summary = DB::transaction(function () use ($source, $target) {
                // Serialize duplicate bulk-copy requests by locking a stable source row.
                Course::where('session1', $source)->orderBy('id')->lockForUpdate()->get(['id']);
                $inventory = $this->bulkCurriculumInventory();
                $summary = ['programmes' => 0, 'courses' => 0, 'duplicates' => 0, 'skipped' => 0, 'conflicted' => []];
                foreach ($inventory as $item) {
                    $programme = $item['programme'];
                    if ($item['already_exists']) {
                        $summary['skipped']++;
                        continue;
                    }
                    if ($item['conflicts']) {
                        $summary['conflicted'][] = $programme;
                        continue;
                    }
                    if ($item['unique'] === 0) {
                        $summary['conflicted'][] = $programme;
                        continue;
                    }

                    DB::table('curriculum_session_states')->insert([
                        'programme' => $programme,
                        'session1' => $target,
                        'status' => 'draft',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    foreach ($item['courses'] as $course) {
                        $new = $course->replicate();
                        $new->session1 = $target;
                        $new->save();
                    }
                    $summary['programmes']++;
                    $summary['courses'] += $item['unique'];
                    $summary['duplicates'] += $item['duplicates'];
                    $this->logCurriculumChange($programme, $target, 'bulk_copy', null,
                        ['source_session' => $source, 'source_rows' => $item['source']],
                        ['target_session' => $target, 'courses_copied' => $item['unique'], 'duplicates_omitted' => $item['duplicates']]);
                }
                return $summary;
            }, 3);
        } catch (\Throwable $e) {
            Log::error('Bulk curriculum copy failed', ['message' => $e->getMessage()]);
            return back()->with('error', 'Bulk copy was rolled back. Check the application log. No source curriculum was changed.');
        }

        $message = "Copied {$summary['courses']} courses in {$summary['programmes']} programmes to {$target}; "
            . "omitted {$summary['duplicates']} identical duplicates; skipped {$summary['skipped']} existing destination programmes.";
        if ($summary['conflicted']) {
            $message .= ' Source conflicts require review in: '.implode(', ', $summary['conflicted']).'.';
        }
        return redirect()->route('curriculum.bulk.preview')->with('success', $message);
    }

    /** Copy the ENTIRE programme curriculum from one academic session to its immediate successor. */
    public function curriculumDuplicate(Request $request)
    {
        $this->ensureCurriculumManager();
        $data = $request->validate([
            'programme' => 'required|string|max:255',
            'sourceSession' => 'required|string|max:9',
            'targetSession' => 'required|string|max:9|different:sourceSession',
        ]);
        if (!$this->validAcademicSession($data['sourceSession']) || !$this->validAcademicSession($data['targetSession'])) {
            return back()->withErrors(['targetSession' => 'Both academic sessions must use YYYY/YYYY+1.'])->withInput();
        }
        $sourceStart = (int) substr($data['sourceSession'], 0, 4);
        $targetStart = (int) substr($data['targetSession'], 0, 4);
        if ($targetStart !== $sourceStart + 1) {
            return back()->withErrors(['targetSession' => 'Target must be the next academic session after the source.'])->withInput();
        }
        if (!CourseStudyAll::where('department', $data['programme'])->exists()) {
            return back()->with('error', 'The selected programme does not exist.');
        }
        try {
            $copied = DB::transaction(function () use ($data) {
                $sourceCourses = Course::where('course', $data['programme'])
                    ->where('session1', $data['sourceSession'])
                    ->orderBy('level')->orderBy('semester')->orderBy('course_code')
                    ->lockForUpdate()->get();
                if ($sourceCourses->isEmpty()) {
                    throw new \DomainException('The selected source session has no courses for this programme.');
                }
                if (DB::table('curriculum_session_states')
                    ->where('programme', $data['programme'])->where('session1', $data['targetSession'])->exists()) {
                    throw new \DomainException('The target session is already registered for this programme.');
                }
                if (Course::where('course', $data['programme'])
                    ->where('session1', $data['targetSession'])->exists()) {
                    throw new \DomainException('Target session already contains courses for this programme. Nothing has been overwritten.');
                }
                $seen = [];
                foreach ($sourceCourses as $existing) {
                    $key = strtoupper(trim($existing->level.'|'.$existing->semester.'|'.$existing->course_code));
                    if (isset($seen[$key])) {
                        throw new \DomainException('Source curriculum contains duplicate course codes within a level and semester. Fix these before copying.');
                    }
                    $seen[$key] = true;
                }
                DB::table('curriculum_session_states')->insertOrIgnore([
                    'programme' => $data['programme'], 'session1' => $data['targetSession'],
                    'status' => 'draft', 'created_at' => now(), 'updated_at' => now(),
                ]);
                foreach ($sourceCourses as $existing) {
                    // replicate() retains course details but produces a distinct new row and ID.
                    $new = $existing->replicate();
                    $new->session1 = $data['targetSession'];
                    $new->save();
                    // Instructor assignments are intentionally NOT copied: they reference source row IDs.
                }
                return $sourceCourses->count();
            }, 3);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
        return redirect()->route('course-setup')
            ->with('success', $copied.' courses copied from '.$data['sourceSession'].' to '.$data['targetSession'].'. Review and adjust the new session before using it for results.');
    }

    /** Publish and lock a completed draft for one programme and session. */
    public function curriculumPublish(Request $request)
    {
        $this->ensureCurriculumManager();
        $data = $request->validate([
            'programme' => 'required|string|max:255',
            'acadSession' => 'required|string|max:9',
        ]);
        if (!Course::where('course', $data['programme'])->where('session1', $data['acadSession'])->exists()) {
            return back()->with('error', 'Cannot publish an empty curriculum.');
        }
        $updated = DB::transaction(function () use ($data) {
            $affected = DB::table('curriculum_session_states')
                ->where('programme', $data['programme'])->where('session1', $data['acadSession'])
                ->where('status', 'draft')->update(['status' => 'published', 'updated_at' => now()]);
            if ($affected) {
                $this->logCurriculumChange($data['programme'], $data['acadSession'], 'publish', null,
                    ['status' => 'draft'], ['status' => 'published']);
            }
            return $affected;
        });
        if (!$updated) {
            return back()->with('error', 'Only draft curricula can be published.');
        }
        return back()->with('success', $data['acadSession'].' curriculum published and locked.');
    }

    public function hodSetup()
    {
        $user = auth()->user();
        $rolePermission = $user->hod_setup;

        if($rolePermission != 1) {
            return redirect()->back()->with('error', 'You do not have permission to this module.');
        }

        $allHod = hod::all();

        return view('layout.hod', compact('allHod'));
    }

    public function hodAdd()
    {
        $allCourse = CourseStudyAll::all();
        $allDepartment = Department::all();

        return view('layout.hod-add', compact('allCourse', 'allDepartment'));
    }

    public function hodAddAction(Request $request)
    {
        // Validate the form input
        $request->validate([
            'department' => 'required|string|max:255',
            'programme' => 'required|string|max:255',
            'fullName' => 'required|string|max:255',
            'signature' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Check if HOD already exists for the department and programme
        $existingHod = Hod::where('dept', $request->department)
            ->where('course', $request->programme)
            ->first();

        if ($existingHod) {
            return back()->with('error', 'An HOD already exists for this department and programme.');
        }

        // Generate a unique file name
        $signatureFile = $request->file('signature');
        $generatedFileName = uniqid() . '.' . $signatureFile->getClientOriginalExtension();

        // Save the file to the public/signature directory
        $signatureFile->move(public_path('signature'), $generatedFileName);

        // Save the HOD record
        Hod::create([
            'dept' => $request->department,
            'course' => $request->programme,
            'hod_name' => $request->fullName,
            'sign' => $generatedFileName, // Save only the generated file name
        ]);


        return redirect()->route('hod-setup')->with('success', 'HOD added successfully.');
    }

    public function hodEdit($id)
    {
        $hod = hod::find($id);

        return view('layout.hod-edit', compact('hod'));
    }

    public function hodEditAction(Request $request, $id)
    {
        // Validate the form input
        $request->validate([
            'department' => 'required|string|max:255',
            'programme' => 'required|string|max:255',
            'fullName' => 'required|string|max:255',
            'signature' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Find the HOD record
        $hod = Hod::findOrFail($id);

        // Update the HOD details
        // $hod->dept = $request->department;
        // $hod->course = $request->programme;
        $hod->hod_name = $request->fullName;

        // Handle signature file if uploaded
        if ($request->hasFile('signature')) {
            // Delete the old signature file if it exists
            $oldSignaturePath = ('public/signature/' . $hod->sign);
            if (File::exists($oldSignaturePath)) {
                File::delete($oldSignaturePath);
            } else {
                Log::warning('File not found for deletion: ' . $oldSignaturePath);
            }   

            // Save the new signature file
            $signatureFile = $request->file('signature');
            $generatedFileName = uniqid() . '.' . $signatureFile->getClientOriginalExtension();
            $signatureFile->move(public_path('signature'), $generatedFileName);

            // Update the signature field in the database
            $hod->sign = $generatedFileName;
        }

        // Save the updated record
        $hod->save();

        return redirect()->route('hod-setup')->with('success', 'HOD updated successfully.');
    }

    public function hodDelete($id)
    {
        // Find the HOD record
        $hod = hod::findOrFail($id);

        // Delete the signature file if it exists
        if ($hod->signature) {
            $oldSignaturePath = ('public/signature/' . $hod->sign);
            if (File::exists($oldSignaturePath)) {
                File::delete($oldSignaturePath);
            } else {
                Log::warning('File not found for deletion: ' . $oldSignaturePath);
            }   
        }

        // Delete the HOD record
        $hod->delete();

        return redirect()->route('hod-setup')->with('success', 'HOD deleted successfully.');
    }

    public function courseAssign($id)
    {
        $this->ensureCurriculumManager();
        // Fetch course assignment information
        $courseInfo = Instructor::where('course_id', $id)->first(); 

        // Fetch course details
        $course = Course::find($id);
        if (!$course) {
            return redirect()->back()->with('error', 'Course not found.');
        }

        // Fetch all instructors
        $instructors = User::where('user_type_status', 3)->get();

        // If the course is not assigned to an instructor
        if (empty($courseInfo)) {
            return view('layout.course-assign', compact('instructors', 'course'));
        } 

        // If the course is already assigned
        $instructorInfo = User::find($courseInfo->instructor_id);
        return view('layout.course-assign', compact('instructorInfo', 'courseInfo', 'instructors', 'course'));
    }

    public function courseAssignAction(Request $request)
    {
        $this->ensureCurriculumManager();
        $data = $request->validate([
            'assignId' => 'required|exists:course,id',
            'instructorId' => 'required|exists:users,id',
        ]);
        $course = Course::findOrFail($data['assignId']);
        $instructor = User::where('id', $data['instructorId'])
            ->where('user_type_status', 3)->firstOrFail();
        $department = CourseStudy::where('dept_name', $course->course)->first();
        if (!$department) {
            return back()->with('error', 'Programme department is not configured.');
        }
        $values = [
            'instructor_id' => $instructor->id,
            'instructor_name' => $instructor->last_name.' '.$instructor->first_name,
            'session1' => $course->session1,
            'department' => $department->dept,
            'programme' => $course->course,
            'level' => $course->level,
            'semester' => $course->semester,
            'course_title' => $course->course_title,
            'course_code' => $course->course_code,
            'course_unit' => $course->course_unit,
            'assign_status' => 'Active',
        ];
        Instructor::updateOrCreate(['course_id' => $course->id], $values);
        return redirect()->route('course-list', $this->curriculumRedirect($course))
            ->with('success', 'Course instructor assignment saved for '.$course->session1.'.');
    }

    public function storeProgramme(Request $request)
    {
        $request->validate([
            'dept' => 'required|string',
            'dept_name' => 'required|string',
            'dept_duration' => 'required|string',
            'dept_abbr' => 'required|string',
        ]);

        // Save to CoursStudy
        $courseStudy = new CourseStudy();
        $courseStudy->dept = $request->dept;
        $courseStudy->dept_name = $request->dept_name;
        $courseStudy->dept_duration = $request->dept_duration;
        $courseStudy->dept_abbr = $request->dept_abbr;
        $courseStudy->save();

        // Save only the programme to CourseStudyAll
        $courseStudyAll = new CourseStudyAll();
        $courseStudyAll->department = $request->dept_name;
        $courseStudyAll->save();

        return redirect()->route('course-setup')->with('success', 'Programme created successfully.');
    }  

    public function printScoreSheet(Request $request)
    {
        $this->ensureCurriculumManager();
        $data = $request->validate([
            'programme' => 'required|string',
            'studentLevel' => 'required|string',
            'semester' => 'required|in:FIRST,SECOND',
            'acadSession' => 'required|string',
            'admission_year' => 'required|integer|min:2000|max:2100',
        ]);
        if (!$this->validAcademicSession($data['acadSession'])) {
            return back()->with('error', 'Invalid academic session.');
        }
        $programme = $data['programme'];
        $studentLevel = $data['studentLevel'];
        $semester = $data['semester'];
        $admission_year = $data['admission_year'];
        $acadSession = $data['acadSession'];
        $courses = DB::table('course')
            ->where('course', $programme)->where('level', $studentLevel)
            ->where('semester', $semester)->where('session1', $acadSession)
            ->orderBy('course_code')->get();
        if ($courses->isEmpty()) {
            return back()->with('error', 'No curriculum found for that academic session.');
        }
        $students = DB::table('registrations')
            ->where('course', $programme)->where('admission_year', $admission_year)
            ->orderBy('surname')->orderBy('first_name')->get();
        $hod = DB::table('hods')->where('course', $programme)->first();
        $pdf = Pdf::loadView('pdf.imputation-sheet', compact(
            'students', 'courses', 'programme', 'studentLevel', 'semester',
            'admission_year', 'acadSession', 'hod'
        ))->setPaper('a4', 'portrait');
        $fileName = preg_replace('/[^A-Za-z0-9_-]+/', '_', $programme.'_'.$studentLevel.'_'.$semester.'_'.$acadSession.'_Imputation_Sheet.pdf');
        return $pdf->download($fileName);
    }



}
