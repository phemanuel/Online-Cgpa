<?php

namespace App\Http\Controllers;
use App\Models\GradingSystem;
use App\Models\Instructor;
use App\Models\Registration;
use App\Models\Result;
use App\Models\ResultCompute;
use App\Models\ResultPassMark;
use App\Models\Course;
use App\Models\CourseStudy;
use App\Models\CourseStudyAll;
use App\Models\StudentLevel;
use App\Models\AdministratorControl;
use App\Models\hod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;


class ResultController extends Controller
{
    //
    public function resultMenu()
    {
        return view('layout.result-menu');
    }

    public function gradingSystem()
    {
        $user = auth()->user();
        $rolePermission = $user->grading_system;

        if($rolePermission != 1) {
            return redirect()->back()->with('error', 'You do not have permission to this module.');
        }

        $grading = GradingSystem::first(); 
        $passMark = ResultPassMArk::first();
        //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => 'Grading System viewed by ' . auth()->user()->last_name . ' '. auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }
        return view('layout.grading', compact('grading','passMark'));
    }

    public function gradingSystemEdit()
    {
        $grading = GradingSystem::first();

        return view('layout.grading-edit', compact('grading'));
    }

    public function gradingSystemEditAction(Request $request)
    {
        try {
            // Validate the incoming request data
            $validated = $request->validate([
                'grade01' => 'required|integer|min:0|max:100',
                'grade02' => 'required|integer|min:0|max:100',
                'unit01' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/', // Allow decimal values (up to 2 decimal places)
                'lgrade1' => 'required|string|max:4',
                'grade11' => 'required|integer|min:0|max:100',
                'grade12' => 'required|integer|min:0|max:100',
                'unit02' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/', // Allow decimal values (up to 2 decimal places)
                'lgrade2' => 'required|string|max:4',
                'grade21' => 'required|integer|min:0|max:100',
                'grade22' => 'required|integer|min:0|max:100',
                'unit03' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/', // Allow decimal values (up to 2 decimal places)
                'lgrade3' => 'required|string|max:4',
                'grade31' => 'required|integer|min:0|max:100',
                'grade32' => 'required|integer|min:0|max:100',
                'unit04' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/', // Allow decimal values (up to 2 decimal places)
                'lgrade4' => 'required|string|max:4',
                'grade41' => 'required|integer|min:0|max:100',
                'grade42' => 'required|integer|min:0|max:100',
                'unit05' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/', // Allow decimal values (up to 2 decimal places)
                'lgrade5' => 'required|string|max:4',
                'grade51' => 'required|integer|min:0|max:100',
                'grade52' => 'required|integer|min:0|max:100',
                'unit06' => 'required|numeric|regex:/^\d+(\.\d{1,2})?$/', // Allow decimal values (up to 2 decimal places)
                'lgrade6' => 'required|string|max:4',
            ]);

            // Assuming there's a single grading record to update
            $grading = GradingSystem::first();

            if (!$grading) {
                return redirect()->back()->withErrors('Grading record not found.');
            }

            // Update the grading record
            $grading->update([
                'grade01' => $validated['grade01'],
                'grade02' => $validated['grade02'],
                'unit01' => $validated['unit01'],
                'lgrade1' => $validated['lgrade1'],
                'grade11' => $validated['grade11'],
                'grade12' => $validated['grade12'],
                'unit02' => $validated['unit02'],
                'lgrade2' => $validated['lgrade2'],
                'grade21' => $validated['grade21'],
                'grade22' => $validated['grade22'],
                'unit03' => $validated['unit03'],
                'lgrade3' => $validated['lgrade3'],
                'grade31' => $validated['grade31'],
                'grade32' => $validated['grade32'],
                'unit04' => $validated['unit04'],
                'lgrade4' => $validated['lgrade4'],
                'grade41' => $validated['grade41'],
                'grade42' => $validated['grade42'],
                'unit05' => $validated['unit05'],
                'lgrade5' => $validated['lgrade5'],
                'grade51' => $validated['grade51'],
                'grade52' => $validated['grade52'],
                'unit06' => $validated['unit06'],
                'lgrade6' => $validated['lgrade6'],
            ]);

            //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => 'Grading system updated by ' . auth()->user()->last_name . ' '. auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }

            return redirect()->route('grading')->with('success', 'Grading System updated successfully.');

        } catch (\Exception $e) {
            // Log the error message
            Log::error('Error updating grading system: ' . $e->getMessage());

            // Return an error response
            return redirect()->back()->withErrors('An error occurred while updating the grading system. Please try again.');
        }
    }

    public function scoreSheet()
    {
        $user = auth()->user();
        $rolePermission = $user->score_sheet;

        if($rolePermission != 1) {
            return redirect()->back()->with('error', 'You do not have permission to this module.');
        }

        return redirect()->route('page-development');
    }

    public function resultEntry()
    {
        $user = auth()->user();
        $rolePermission = $user->result_entry;

        if($rolePermission != 1) {
            return redirect()->back()->with('error', 'You do not have permission to this module.');
        }

        if($user->user_type_status == 1 OR $user->user_type_status == 2) {
            return redirect()->route('result-entry-admin');
        }
        else{
            $assignedCourse = Instructor::where('instructor_id', $user->id)->get();

            if($assignedCourse->count() == 0) {
                return redirect()->back()->with('error','You have not been assigned to any courses.');
            }

            //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => 'Result entry viewed by ' . auth()->user()->last_name . ' '. auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }

            return view('layout.result-entry', compact('assignedCourse'));
        }
        
    }

    public function resultEntryAdmin()
    {
        $user = auth()->user();
        $rolePermission = $user->result_entry;

        if($rolePermission != 1) {
            return redirect()->back()->with('error', 'You do not have permission to this module.');
        }

        if ($user->user_type_status == 1 || $user->department == "ICT") {
            // Superadmin or ICT department → see all programmes
            $programmes = CourseStudyAll::orderBy('department', 'asc')->get();
        } else {
            // Other users → only see their department’s programmes
            $programmes = CourseStudyAll::where('dept', $user->department)
                ->orderBy('department', 'asc')
                ->get();
        }

        $allLevel = StudentLevel::all();

        return view('layout.result-entry-admin', compact('programmes', 'allLevel'));

    }    

    public function resultEntryView($id)
    {
        $user = auth()->user();
        
        // Get the assigned course details for the instructor
        $assignedCourse = Instructor::where('id', $id)->first();
        $admissionYear = $assignedCourse->session1;
        $year = substr($admissionYear, 0, 4);

        // Get the students registered in the course's programme and level for the given academic session
        $students = Registration::where('course', $assignedCourse->programme)
            // ->where('class', $assignedCourse->level)
            ->where('admission_year', $year)
            ->get();
        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'No students found for the selected programme, level, and academic session.');
        }

        // Get courses for the assigned course details
        $courses = Course::where('course', $assignedCourse->programme)
            ->where('level', $assignedCourse->level)
            ->where('semester', $assignedCourse->semester)
            ->get();

        // Get existing results
        $existingResults = Result::where('course', $assignedCourse->programme)
            ->where('class', $assignedCourse->level)
            ->where('session1', $year)
            ->where('semester', $assignedCourse->semester)
            ->get();

        // Get admission numbers of students who already have results
        $existingAdmissionNos = $existingResults->pluck('admission_no')->toArray();

        // Create results for only students without result records
        $newStudents = $students->filter(function ($student) use ($existingAdmissionNos) {
            return !in_array($student->admission_no, $existingAdmissionNos);
        });

        foreach ($newStudents as $student) {
            $resultData = new Result();
            $resultData->admission_no = $student->admission_no;
            $resultData->surname = $student->surname;
            $resultData->first_name = $student->first_name;
            $resultData->other_name = $student->other_name;
            $resultData->semester = $assignedCourse->semester;
            $resultData->course = $assignedCourse->programme;
            $resultData->class = $assignedCourse->level;
            $resultData->session1 = $year;
            $resultData->picture_dir = $student->picture_dir;

            $courseIndex = 1;
            foreach ($courses as $course) {
                $resultData->{'subject' . $courseIndex} = $course->course_title;
                $resultData->{'ctitle' . $courseIndex} = $course->course_code;
                $resultData->{'unit' . $courseIndex} = $course->course_unit;
                $resultData->{'score' . $courseIndex} = 0;
                $courseIndex++;
            }

            $resultData->no_of_course = $courses->count();
            $resultData->save();
        }

        // Re-fetch updated results if new ones were added
        $updatedResults = Result::where('course', $assignedCourse->programme)
            ->where('class', $assignedCourse->level)
            ->where('session1', $year)
            ->where('semester', $assignedCourse->semester)
            ->get();

        // Prepare student scores
        $studentScores = [];
        foreach ($updatedResults as $result) {
            foreach ($courses as $course) {
                $courseIndex = $courses->search(function ($item) use ($course) {
                    return $item->course_title === $course->course_title;
                }) + 1;

                $studentScores[$result->admission_no][$course->id] = $result->{'score' . $courseIndex} ?? 0;
            }
        }
        $stdLevel = $assignedCourse->level;
        $semester = $assignedCourse->semester;

        //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => 'Result entry viewed by ' . auth()->user()->last_name . ' '. auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }
        return view('layout.result-entry-view', compact(
            'students', 'updatedResults', 'assignedCourse', 'courses', 'studentScores', 'stdLevel', 'semester'
        ));
    }

    private function getPreviousLevelAndSemester($stdLevel, $semester)
    {
        $levelOrder = ['NDI', 'NDII', 'HNDI', 'HNDII', '100', '200', '300'];
        $currentIndex = array_search($stdLevel, $levelOrder);

        if ($semester === 'First') {
            // If it's the First semester, go back to previous level's Second semester
            $prevSemester = 'Second';
            $prevLevel = $currentIndex > 0 ? $levelOrder[$currentIndex - 1] : null;
        } else {
            // If it's Second semester, previous semester is First of the same level
            $prevSemester = 'First';
            $prevLevel = $stdLevel;
        }

        return [$prevLevel, $prevSemester];
    }


    /**
     * Admin result entry.
     * Existing results are read-only on page load: never append courses or rewrite units.
     * New placeholder rows use exactly one explicitly selected curriculum session,
     * or one unambiguous available session. Academic admission year remains separate.
     */
    public function resultEntryAdminView(Request $request)
    {
        $user = auth()->user();
        if (!$user || (int) $user->result_entry !== 1) {
            return redirect()->back()->with('error', 'You do not have permission to access result entry.');
        }

        $validated = $request->validate([
            'acad_session' => 'required|integer|min:2010|max:2100',
            'programme' => 'required|string|exists:course_study_all,department',
            'stdLevel' => 'required|string|in:100,200,300,NDI,NDII,HNDI,HNDII',
            'semester' => 'required|string|in:FIRST,SECOND,First,Second',
            'curriculum_session' => ['nullable', 'regex:/^20\d{2}\/20\d{2}$/'],
        ]);

        $admissionYear = (string) $validated['acad_session'];
        $programme = $validated['programme'];
        $stdLevel = $validated['stdLevel'];
        $semester = $validated['semester']; // Preserve stored FIRST/SECOND values.
        $curriculumSession = $validated['curriculum_session'] ?? null;

        $passMark = ResultPassMark::first();
        if (!$passMark || (float) $passMark->pass_mark <= 0) {
            return redirect()->route('grading')
                ->with('error', 'Please set the pass mark before proceeding.');
        }

        // Keep the selected cohort separate from the curriculum academic session.
        $students = Registration::where('course', $programme)
            ->where('admission_year', $admissionYear)
            ->get();
        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'No registered students found for the selected programme and admission year.');
        }

        $existingResults = Result::where('course', $programme)
            ->where('class', $stdLevel)
            ->where('session1', $admissionYear)
            ->where('semester', $semester)
            ->orderBy('id')
            ->get();

        $computationExists = ResultCompute::where('course', $programme)
            ->where('class', $stdLevel)
            ->where('session1', $admissionYear)
            ->where('semester', $semester)
            ->exists();

        $existingAdmissionNumbers = $existingResults->pluck('admission_no')->map(
            static fn ($value) => trim((string) $value)
        )->all();
        $newStudents = $students->filter(static function ($student) use ($existingAdmissionNumbers) {
            return !in_array(trim((string) $student->admission_no), $existingAdmissionNumbers, true);
        });

        // Inspect actual result slot columns instead of assuming 19 or 50.
        $resultColumns = array_fill_keys(\Illuminate\Support\Facades\Schema::getColumnListing('results'), true);
        $maxSlots = 0;
        for ($i = 1; $i <= 50; $i++) {
            if (!isset($resultColumns["subject{$i}"], $resultColumns["ctitle{$i}"],
                       $resultColumns["unit{$i}"], $resultColumns["score{$i}"])) {
                break;
            }
            $maxSlots = $i;
        }
        if ($maxSlots === 0) {
            return redirect()->back()->with('error', 'The results table has no complete course slots. Check its structure.');
        }

        $curriculumCourses = collect();
        // New records must never be generated from a mixture of academic sessions.
        // When no new records are needed, existing result rows can be displayed as stored.
        if ($newStudents->isNotEmpty() && !$computationExists) {
            $availableSessions = Course::where('course', $programme)
                ->where('level', $stdLevel)
                ->where('semester', $semester)
                ->whereNotNull('session1')
                ->distinct()
                ->pluck('session1')
                ->filter()
                ->values();

            if (!$curriculumSession) {
                if ($availableSessions->count() !== 1) {
                    return redirect()->back()->withInput()->with('error',
                        'Select the curriculum academic session before creating results. '
                        . 'The selected programme/level/semester has '
                        . $availableSessions->count() . ' available curriculum sessions. '
                        . 'Admission year and curriculum session are different.');
                }
                $curriculumSession = (string) $availableSessions->first();
            }

            $curriculumCourses = Course::where('course', $programme)
                ->where('session1', $curriculumSession)
                ->where('level', $stdLevel)
                ->where('semester', $semester)
                ->orderBy('id')
                ->get();

            if ($curriculumCourses->isEmpty()) {
                return redirect()->back()->withInput()->with('error',
                    "No curriculum found for {$programme}, {$stdLevel} {$semester}, {$curriculumSession}.");
            }
            if ($curriculumCourses->count() > $maxSlots) {
                return redirect()->back()->with('error',
                    "Curriculum has {$curriculumCourses->count()} courses, but the results table supports {$maxSlots} complete slots. No results were changed.");
            }

            // Course codes must be unique within the selected session.
            $codes = [];
            foreach ($curriculumCourses as $course) {
                $key = strtoupper(preg_replace('/\\s+/', '', trim((string) $course->course_code)));
                if ($key === '' || isset($codes[$key])) {
                    return redirect()->back()->with('error',
                        "Missing or duplicate course code {$course->course_code} in the selected curriculum. No results were changed.");
                }
                $codes[$key] = true;
            }

            // Create placeholders only for students without records; do not update old rows.
            // Prevent placeholder creation after computation.
            DB::transaction(function () use ($newStudents, $programme, $stdLevel, $semester,
                $admissionYear, $curriculumCourses, &$existingResults) {
                foreach ($newStudents as $student) {
                    $alreadyExists = Result::where('admission_no', $student->admission_no)
                        ->where('course', $programme)
                        ->where('class', $stdLevel)
                        ->where('session1', $admissionYear)
                        ->where('semester', $semester)
                        ->exists();
                    if ($alreadyExists) {
                        continue;
                    }
                    $result = new Result();
                    $result->admission_no = $student->admission_no;
                    $result->surname = $student->surname;
                    $result->first_name = $student->first_name;
                    $result->other_name = $student->other_name;
                    $result->semester = $semester;
                    $result->course = $programme;
                    $result->class = $stdLevel;
                    $result->session1 = $admissionYear;
                    $result->picture_dir = $student->picture_dir;
                    foreach ($curriculumCourses as $index => $course) {
                        $slot = $index + 1;
                        $result->{"subject{$slot}"} = $course->course_title;
                        $result->{"ctitle{$slot}"} = $course->course_code;
                        $result->{"unit{$slot}"} = $course->course_unit;
                        $result->{"score{$slot}"} = 0;
                    }
                    $result->no_of_course = $curriculumCourses->count();
                    $result->save();
                    $existingResults->push($result);
                }
            });
        }

        // All existing records retain their original slots, titles, scores and units.
        $studentsWithFailedCourses = [];
        if ($computationExists) {
            foreach ($existingResults as $result) {
                $failed = [];
                for ($i = 1; $i <= $maxSlots; $i++) {
                    $code = trim((string) ($result->{"ctitle{$i}"} ?? ''));
                    $score = $result->{"score{$i}"} ?? null;
                    if ($code !== '' && $code !== 'REPEAT' && is_numeric($score)
                        && (float) $score < (float) $passMark->pass_mark) {
                        $failed[] = $code;
                    }
                }
                if ($failed) {
                    $studentsWithFailedCourses[$result->admission_no] = $failed;
                }
            }
        }

        $currentCourses = collect();
        $maxSubjects = 0;
        foreach ($existingResults as $result) {
            $limit = min($maxSlots, max(0, (int) $result->no_of_course));
            for ($i = 1; $i <= $limit; $i++) {
                $subject = $result->{"subject{$i}"} ?? null;
                $ctitle = $result->{"ctitle{$i}"} ?? null;
                $unit = $result->{"unit{$i}"} ?? null;
                if ($subject && $ctitle && strtoupper(trim((string) $ctitle)) !== 'REPEAT') {
                    $maxSubjects = max($maxSubjects, $i);
                    $currentCourses->push((object) [
                        'course_title' => $subject,
                        'course_code' => $ctitle,
                        'course_unit' => $unit,
                        'index' => $i,
                        'is_failed' => false,
                    ]);
                }
            }
        }
        $courses = $currentCourses->unique('course_code')->values();
        $totalCourses = $courses->count();
        $studentScores = [];
        foreach ($existingResults as $result) {
            for ($i = 1; $i <= $maxSubjects; $i++) {
                $studentScores[$result->admission_no][$i] = $result->{"score{$i}"} ?? 0;
            }
        }

        if (auth()->check()) {
            \App\Models\LogActivity::create([
                'user_id' => auth()->id(),
                'ip_address' => request()->ip(),
                'activity' => 'Result entry viewed by ' . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                'activity_date' => now(),
            ]);
        }

        // Display saved Result rows rather than the Registration cohort.
        // Historical results may exist for students who are no longer present
        // in the registrations selection. Each row is rendered with the
        // original admission number, saved score slots, and Result ID.
        // This assignment does NOT modify any database records.
        $students = $existingResults->sortBy('admission_no')->values();

        return view('layout.result-entry-view-admin', compact(
            'students', 'existingResults', 'courses', 'studentScores',
            'programme', 'admissionYear', 'stdLevel', 'semester', 'totalCourses',
            'studentsWithFailedCourses', 'computationExists', 'passMark'
        ));
    }

    private function getPreviousLevel($currentLevel)
    {
        $map = [
            '100' => null,
            'NDI' => null,
            '200' => '100',
            'NDII' => 'NDI',
            '300' => '200',
            'HNDI' => 'null',
            'HNDII' => 'HNDI',
        ];

        return $map[$currentLevel] ?? null;
    }


    public function saveScore(Request $request)
    {
        try {
            $validated = $request->validate([
                'student_id' => 'required|integer',
                'course_id' => 'required|integer',
                'course_index' => 'required|integer',
                'course_title' => 'required|string',
                'course_unit' => 'required|integer',
                'course_code' => 'required|string',
                'score' => 'required|numeric|min:0|max:100',
            ]);

            // Log information about the incoming request
            Log::info('Processing score update.', $validated);            
            $courseTitle = $validated['course_title'];
            $courseCode = $validated['course_code'];
            $admissionNo = $request->admission_no;
            $currentScore = $request->score;

            

            // Find the result entry
            $result = Result::where('admission_no', $request->admission_no)
                ->where('class', $request->class)
                ->where('semester', $request->semester)
                ->first();

            if ($result) {
                $courseIndex = 'score' . $validated['course_index'];
                $result->{$courseIndex} = $validated['score'];
                $result->save();

            //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => "{$admissionNo} Student score({$currentScore}) for {$courseTitle}({$courseCode}) updated by " . auth()->user()->last_name . ' '. auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }

                return response()->json(['message' => 'Score saved successfully.']);
            }            

            return response()->json(['message' => 'Result record not found.'], 404);

        } catch (\Exception $e) {
            Log::error('Error saving score.', [
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['message' => 'An error occurred.'], 500);
        }
    }

    public function resultCompute()
    {
        $user = auth()->user();
        $rolePermission = $user->result_compute;

        if($rolePermission != 1) {
            return redirect()->back()->with('error', 'You do not have permission to this module.');
        }
        
        if ($user->user_type_status == 1 || $user->department == "ICT") {
            // Superadmin or ICT department → see all programmes
            $programmes = CourseStudyAll::orderBy('department', 'asc')->get();
        } else {
            // Other users → only see their department’s programmes
            $programmes = CourseStudyAll::where('dept', $user->department)
                ->orderBy('department', 'asc')
                ->get();
        }

        $allLevel = StudentLevel::all();

        return view('layout.result-compute', compact('programmes','allLevel'));
    }

    public function resultComputeAction(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'stdLevel'     => 'required|string',
            'semester'     => 'required|string',
            'acad_session' => 'required|string',
            'programme'    => 'required|string',
        ]);

        // Retrieve validated input
        $level       = $validatedData['stdLevel'];
        $semester    = ucfirst(strtolower($validatedData['semester'])); // Normalize to 'First', 'Second', etc.
        $acadSession = $validatedData['acad_session'];
        $programme   = $validatedData['programme'];

        $courseStudy = CourseStudy::where('dept_name', $validatedData['programme'])->first();
        $courseDuration = $courseStudy->dept_duration;
       
            
        if($courseDuration == 2 && $programme == 'Diploma for Health Technicians'){
            // Define the mapping of level and semester combinations to methods
            $methodMap = [
                '200'  => ['First' => 'firstSemester200',  'Second' => 'secondSemester200'],
                '300'  => ['First' => 'firstSemester300',  'Second' => 'secondSemester300'],            
               
            ];
           
        }
        
         elseif($courseDuration == 2 && $programme == 'Diploma in Community Health(CHEW)(DE)'){
            // Define the mapping of level and semester combinations to methods
            $methodMap = [
                '200'  => ['First' => 'firstSemester200',  'Second' => 'secondSemester200'],
                '300'  => ['First' => 'firstSemester300',  'Second' => 'secondSemester300'],            
               
            ];
           
        }

        elseif($courseDuration == 2){
            // Define the mapping of level and semester combinations to methods
            $methodMap = [
                '100'  => ['First' => 'firstSemester100',  'Second' => 'secondSemester100'],
                '200'  => ['First' => 'firstSemester300',  'Second' => 'secondSemester300'],                
                'NDI'  => ['First' => 'firstSemester100',  'Second' => 'secondSemester100'],
                'NDII' => ['First' => 'firstSemester300', 'Second' => 'secondSemester300'],
                'HNDI'  => ['First' => 'firstSemester100',  'Second' => 'secondSemester100'],
                'HNDII' => ['First' => 'firstSemester300', 'Second' => 'secondSemester300'],
            ];
        }
       
        elseif($courseDuration == 3){
            // Define the mapping of level and semester combinations to methods
            $methodMap = [
                '100'  => ['First' => 'firstSemester100',  'Second' => 'secondSemester100'],
                '200'  => ['First' => 'firstSemester200',  'Second' => 'secondSemester200'],
                '300'  => ['First' => 'firstSemester300',  'Second' => 'secondSemester300'],
                // 'NDI'  => ['First' => 'firstSemester100',  'Second' => 'secondSemester100'],
                // 'NDII' => ['First' => 'firstSemester300', 'Second' => 'secondSemester300'],
            ];
        }
        

        // Check if the provided level and semester have a corresponding method
        if (isset($methodMap[$level][$semester])) {
            $method = $methodMap[$level][$semester];
            return $this->$method($acadSession, $programme, $level, $semester, $request);
        }        

        // Handle other cases or return a default response
        return redirect()->back()->with('error', 'Invalid selection made.');
    }

    public function firstSemester100($acadSession, $programme, $level, $semester, Request $request)
    {
        $collegeInfo = AdministratorControl::first();

        // Check if result already computed
        $resultComputeExists = ResultCompute::where('semester', $semester)
            ->where('class', $level)
            ->where('session1', $acadSession)
            ->where('course', $programme)
            ->exists();

        if ($resultComputeExists) {
            return redirect()->back()->with('error', 'The result has been computed already. You can either preview, or delete and recompute.');
        }

        //----Get total course unit--------
        $courseUnitTotal = Course::where('course', $programme)
        ->where('semester', $semester)
        ->where('level', $level)
        ->sum('course_unit');  

        // Retrieve student results
        $results = Result::where('semester', $semester)
            ->where('class', $level)
            ->where('session1', $acadSession)
            ->where('course', $programme)
            ->get();

        $totalStudent  = $results->count();
        

        if ($results->isEmpty()) {
            return redirect()->back()->with('error', 'The result is unavailable at the moment, please enter the results.');
        }

        $grading = GradingSystem::first();

        // Define grading structure
        $grades = [
            ['min' => $grading->grade01, 'max' => $grading->grade02, 'unit' => $grading->unit01, 'letter_grade' => $grading->lgrade1],
            ['min' => $grading->grade11, 'max' => $grading->grade12, 'unit' => $grading->unit02, 'letter_grade' => $grading->lgrade2],
            ['min' => $grading->grade21, 'max' => $grading->grade22, 'unit' => $grading->unit03, 'letter_grade' => $grading->lgrade3],
            ['min' => $grading->grade31, 'max' => $grading->grade32, 'unit' => $grading->unit04, 'letter_grade' => $grading->lgrade4],
            ['min' => $grading->grade41, 'max' => $grading->grade42, 'unit' => $grading->unit05, 'letter_grade' => $grading->lgrade5],
            ['min' => $grading->grade51, 'max' => $grading->grade52, 'unit' => $grading->unit06, 'letter_grade' => $grading->lgrade6],
        ];

        // Initialize studentData
        $studentData = [];

        foreach ($results as $index => $result) {
            $totalPassedCourses = 0;
            $totalFailedCourses = 0;
            $totalCourseUnits = 0;
            $gpaPoints = 0;
            $failedTitles = [];

            // Build student info
            $studentData[$index] = [
                'stuno' => $result->admission_no,
                'stusurname' => $result->surname . ' ' . $result->firstname . ' ' . $result->othername,
                'surname' => $result->surname,
                'firstname' => $result->first_name,
                'othername' => $result->other_name,
                'class' => $result->class,
                'noofcoursekeep' => $result->no_of_course,
                'studpicture' => $result->picture_dir,
                'coursekeep' => $result->course,
                'courses' => [],
            ];

            // Loop through up to 15 courses
            for ($i = 0; $i < 15; $i++) {
                $scoreField = 'score' . ($i + 1);
                $unitField = 'unit' . ($i + 1);
                $titleField = 'ctitle' . ($i + 1);
                $subjectField = 'subject'. ($i + 1);

                $examScore = $result->$scoreField ?? 0;
                $courseUnit = (int) $result->$unitField ?? 0;                
                $courseTitle = trim($result->$titleField ?? '');
                $subjectTitle = trim($result->$subjectField ?? '');

                // Save raw scores and titles
                $studentData[$index]['courses'][$i] = [
                    'subjectTitle' => $subjectTitle,
                    'courseTitle' => $courseTitle,
                    'courseUnit' => $courseUnit,
                    'examScore' => $examScore,
                    'grade' => 'F',  // Default grade if score is less than 50
                ];

                if (empty($courseTitle)) {
                    continue;
                }

                // $totalCourseUnits += $courseUnit;
                $totalCourseUnits = $courseUnitTotal;

                // Grade computation
                $gradeUnit = 0;
                $letter = 'F';
                foreach ($grades as $grade) {
                    if ($examScore >= $grade['min'] && $examScore <= $grade['max']) {
                        $gradeUnit = $grade['unit'];
                        $letter = $grade['letter_grade'];
                        break;
                    }
                }

                if ($examScore >= 50) {
                    $totalPassedCourses++;
                    $gpaPoints += $courseUnit * $gradeUnit;
                } else {
                    if ($examScore > 0) {
                        $failedTitles[] = $courseTitle;
                        $totalFailedCourses++;
                    }
                }

                // Assign grade to the course
                $studentData[$index]['courses'][$i]['grade'] = $letter;
            }

            $studentData[$index]['totalPassed'] = $totalPassedCourses;
            $studentData[$index]['totalFailed'] = $totalFailedCourses;
            $studentData[$index]['totalUnits'] = $totalCourseUnits;
            $studentData[$index]['failedRemarks'] = $failedTitles;
            $studentData[$index]['totalGradePoints'] = $gpaPoints;

            // GPA & Letter Grade
            if ($totalCourseUnits > 0) {
                $gpa = $gpaPoints / $totalCourseUnits;
                $studentData[$index]['totalGPA'] = round($gpa, 2);

                if ($gpa >= $grading->grade51) {
                    $letterGrade = $grading->lgrade6;
                } elseif ($gpa >= $grading->grade41) {
                    $letterGrade = $grading->lgrade5;
                } elseif ($gpa >= $grading->grade31) {
                    $letterGrade = $grading->lgrade4;
                } elseif ($gpa >= $grading->grade21) {
                    $letterGrade = $grading->lgrade3;
                } elseif ($gpa >= $grading->grade11) {
                    $letterGrade = $grading->lgrade2;
                } else {
                    $letterGrade = $grading->lgrade1;
                }

                $studentData[$index]['letterGrade'] = $letterGrade;
            }

            $studentData[$index]['remarks'] = $totalFailedCourses > 0 ? 'HAS CARRYOVER' : 'PASSED ALL';
        }

        // Paginate and get current student data
        $page = $request->query('page', 1);  // Get the current page or default to page 1
        $resultsPerPage = 1;  // This can be adjusted depending on how many results you want per page

        $paginatedResults = Result::where('semester', $semester)
            ->where('class', $level)
            ->where('session1', $acadSession)
            ->where('course', $programme)
            ->paginate($resultsPerPage);

        $total = $paginatedResults->total(); // Get the total number of records
        //---save results to db-----
        foreach ($studentData as $index => $data) {
            $compute = new \App\Models\ResultCompute();
        
            $compute->admission_no = $data['stuno'] ?? '';
            $compute->surname = $data['surname'] ?? '';
            $compute->first_name = $data['firstname'] ?? '';
            $compute->other_name = $data['othername'] ?? '';
            $compute->student_full_name = $data['surname'] . ' ' . $data['firstname'] . ' ' . $data['othername'];
            $compute->class = $data['class'] ?? '';
            $compute->semester = $semester;
            $compute->session1 = $acadSession;
            $compute->course = $data['coursekeep'] ?? '';
            $compute->no_of_course = $data['noofcoursekeep'] ?? 0;
            $compute->picture_dir = $data['studpicture'] ?? '';
            $compute->gpa = $data['totalGPA'] ?? 0;
            $compute->total_grade_point = $data['totalGradePoints'] ?? 0;
            $compute->total_course_unit = $data['totalUnits'] ?? 0;
            $compute->total_failed_course = $data['totalFailed'] ?? 0;
            $compute->failed_course = !empty($data['failedRemarks']) ? implode(', ', $data['failedRemarks']) : '';
            $compute->remark = $data['remarks'] ?? 'PASSED ALL';
        
            if (!empty($data['courses'])) {
                foreach ($data['courses'] as $i => $course) {
                    $col = $i + 1;
                    if ($col > 19) break;
        
                    $unit = $course['courseUnit'] ?? 0;
                    $score = $course['examScore'] ?? 0;
                    $gradePoint = 0;
                    $letterGrade = 'F';
        
                    // Determine grade and point based on grading scheme
                    foreach ($grades as $grade) {
                        if ($score >= $grade['min'] && $score <= $grade['max']) {
                            $gradePoint = $grade['unit'];
                            $letterGrade = $grade['letter_grade'];
                            break;
                        }
                    }
        
                    $compute["subject{$col}"] = $course['subjectTitle'] ?? '';
                    $compute["score{$col}"] = $score;
                    $compute["unit{$col}"] = $unit;
                    $compute["subjectgrade{$col}"] = $letterGrade ?? '';
                    $compute["ctitle{$col}"] = $course['courseTitle'] ?? '';
                    $compute["ctotal{$col}"] = $unit * $gradePoint;
                }
            }
        
            if (!empty($data['failedRemarks'])) {
                foreach ($data['failedRemarks'] as $i => $fail) {
                    if ($i < 15) {
                        $compute["carryover" . ($i + 1)] = $fail;
                    }
                }
            }
            $compute->sn = $index + 1;
            $compute->save();            

        }
        //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => "Student results for {$acadSession} {$programme} {$level} {$semester} computed by " . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }
        return redirect()->route('result-compute')->with('success' , 'Result Computed Successfuly.');
        
    }

    public function secondSemester100($acadSession, $programme, $level, $semester, Request $request)
{
    $collegeInfo = AdministratorControl::first();

    try {

        // ---------------------------------------------------------
        // Check if second semester result has already been computed
        // ---------------------------------------------------------
        $resultComputeExists = ResultCompute::where('semester', $semester)
            ->where('class', $level)
            ->where('session1', $acadSession)
            ->where('course', $programme)
            ->exists();

        if ($resultComputeExists) {
            return redirect()->back()->with(
                'error',
                'The result has been computed already. You can either preview, or delete and recompute.'
            );
        }


        // ---------------------------------------------------------
        // Get total course unit for the second semester
        // ---------------------------------------------------------
        $courseUnitTotal = Course::where('course', $programme)
            ->where('semester', $semester)
            ->where('level', $level)
            ->sum('course_unit');


        // ---------------------------------------------------------
        // Retrieve FIRST SEMESTER computed results
        // ---------------------------------------------------------
        $stdGpaFirst = ResultCompute::where('semester', 'First')
            ->where('class', $level)
            ->where('session1', $acadSession)
            ->where('course', $programme)
            ->get();


        if ($stdGpaFirst->isEmpty()) {
            return redirect()->back()->with(
                'error',
                'The First semester results are not available.'
            );
        }


        // ---------------------------------------------------------
        // Retrieve SECOND SEMESTER student results
        // ---------------------------------------------------------
        $results = Result::where('semester', $semester)
            ->where('class', $level)
            ->where('session1', $acadSession)
            ->where('course', $programme)
            ->get();


        if ($results->isEmpty()) {
            return redirect()->back()->with(
                'error',
                'The result is unavailable at the moment, please enter the results.'
            );
        }


        // ---------------------------------------------------------
        // Grading system
        // ---------------------------------------------------------
        $grading = GradingSystem::first();

        if (!$grading) {
            return redirect()->back()->with(
                'error',
                'Grading system has not been configured.'
            );
        }


        // ---------------------------------------------------------
        // Define grading structure
        // ---------------------------------------------------------
        $grades = [
            [
                'min' => $grading->grade01,
                'max' => $grading->grade02,
                'unit' => $grading->unit01,
                'letter_grade' => $grading->lgrade1
            ],
            [
                'min' => $grading->grade11,
                'max' => $grading->grade12,
                'unit' => $grading->unit02,
                'letter_grade' => $grading->lgrade2
            ],
            [
                'min' => $grading->grade21,
                'max' => $grading->grade22,
                'unit' => $grading->unit03,
                'letter_grade' => $grading->lgrade3
            ],
            [
                'min' => $grading->grade31,
                'max' => $grading->grade32,
                'unit' => $grading->unit04,
                'letter_grade' => $grading->lgrade4
            ],
            [
                'min' => $grading->grade41,
                'max' => $grading->grade42,
                'unit' => $grading->unit05,
                'letter_grade' => $grading->lgrade5
            ],
            [
                'min' => $grading->grade51,
                'max' => $grading->grade52,
                'unit' => $grading->unit06,
                'letter_grade' => $grading->lgrade6
            ],
        ];


        // ---------------------------------------------------------
        // IMPORTANT:
        // Build first semester data using ADMISSION NUMBER
        // instead of collection index.
        // ---------------------------------------------------------
        $firstSemesterData = [];

        foreach ($stdGpaFirst as $firstResult) {

            $admissionNo = trim($firstResult->admission_no);

            if (empty($admissionNo)) {
                continue;
            }

            $firstSemesterData[$admissionNo] = [
                'gpa' => (float) $firstResult->gpa,
                'totalFailedCourses' => (int) $firstResult->total_failed_course,
                'totalCourseUnits' => (float) $firstResult->total_course_unit,
                'totalGradePoints' => (float) $firstResult->total_grade_point,
            ];
        }


        // ---------------------------------------------------------
        // Student data to be saved
        // ---------------------------------------------------------
        $studentData = [];


        // ---------------------------------------------------------
        // Process SECOND SEMESTER results
        // ---------------------------------------------------------
        foreach ($results as $result) {

            $admissionNo = trim($result->admission_no);


            // -----------------------------------------------------
            // Find THIS student's first semester result
            // -----------------------------------------------------
            if (!isset($firstSemesterData[$admissionNo])) {

                \Log::warning(
                    'First semester result not found for student during second semester computation.',
                    [
                        'admission_no' => $admissionNo,
                        'session' => $acadSession,
                        'level' => $level,
                        'programme' => $programme,
                        'semester' => $semester,
                    ]
                );

                // Do NOT treat missing first semester GPA as 0.
                continue;
            }


            // Get this student's first semester information
            $firstData = $firstSemesterData[$admissionNo];


            // -----------------------------------------------------
            // Initialize student calculations
            // -----------------------------------------------------
            $totalPassedCourses = 0;
            $totalFailedCourses = 0;
            $totalCourseUnits = 0;
            $gpaPoints = 0;
            $failedTitles = [];


            // -----------------------------------------------------
            // Build student information
            // -----------------------------------------------------
            $student = [
                'stuno' => $admissionNo,

                'stusurname' =>
                    $result->surname . ' ' .
                    $result->firstname . ' ' .
                    $result->othername,

                'surname' => $result->surname,
                'firstname' => $result->first_name,
                'othername' => $result->other_name,

                'class' => $result->class,

                'noofcoursekeep' => $result->no_of_course,

                'studpicture' => $result->picture_dir,

                'coursekeep' => $result->course,

                'courses' => [],
            ];


            // -----------------------------------------------------
            // Process up to 15 courses
            // -----------------------------------------------------
            for ($i = 0; $i < 15; $i++) {

                $scoreField = 'score' . ($i + 1);
                $unitField = 'unit' . ($i + 1);
                $titleField = 'ctitle' . ($i + 1);
                $subjectField = 'subject' . ($i + 1);


                $examScore = $result->$scoreField ?? 0;

                $courseUnit = (int) ($result->$unitField ?? 0);

                $courseTitle = trim($result->$titleField ?? '');

                $subjectTitle = trim($result->$subjectField ?? '');


                // -------------------------------------------------
                // Save raw course information
                // -------------------------------------------------
                $student['courses'][$i] = [
                    'subjectTitle' => $subjectTitle,
                    'courseTitle' => $courseTitle,
                    'courseUnit' => $courseUnit,
                    'examScore' => $examScore,
                    'grade' => 'F',
                ];


                // Skip empty course
                if (empty($courseTitle)) {
                    continue;
                }


                // -------------------------------------------------
                // Use the configured total course unit
                // -------------------------------------------------
                $totalCourseUnits = $courseUnitTotal;


                // -------------------------------------------------
                // Determine grade
                // -------------------------------------------------
                $gradeUnit = 0;
                $letter = 'F';


                foreach ($grades as $grade) {

                    if (
                        $examScore >= $grade['min'] &&
                        $examScore <= $grade['max']
                    ) {

                        $gradeUnit = $grade['unit'];
                        $letter = $grade['letter_grade'];

                        break;
                    }
                }


                // -------------------------------------------------
                // Passed / failed courses
                // -------------------------------------------------
                if ($examScore >= 50) {

                    $totalPassedCourses++;

                    $gpaPoints += $courseUnit * $gradeUnit;

                } else {

                    if ($examScore > 0) {

                        $failedTitles[] = $courseTitle;

                        $totalFailedCourses++;
                    }
                }


                // Store grade
                $student['courses'][$i]['grade'] = $letter;
            }


            // -----------------------------------------------------
            // Second semester totals
            // -----------------------------------------------------
            $student['totalPassed'] = $totalPassedCourses;

            $student['totalFailed'] = $totalFailedCourses;

            $student['totalUnits'] = $totalCourseUnits;

            $student['failedRemarks'] = $failedTitles;

            $student['totalGradePoints'] = $gpaPoints;


            // -----------------------------------------------------
            // Calculate SECOND semester GPA
            // -----------------------------------------------------
            $secondGPA = 0;

            if ($totalCourseUnits > 0) {

                $secondGPA = $gpaPoints / $totalCourseUnits;

                $student['totalGPA'] = round($secondGPA, 2);


                // Determine GPA letter grade
                if ($secondGPA >= $grading->grade51) {

                    $letterGrade = $grading->lgrade6;

                } elseif ($secondGPA >= $grading->grade41) {

                    $letterGrade = $grading->lgrade5;

                } elseif ($secondGPA >= $grading->grade31) {

                    $letterGrade = $grading->lgrade4;

                } elseif ($secondGPA >= $grading->grade21) {

                    $letterGrade = $grading->lgrade3;

                } elseif ($secondGPA >= $grading->grade11) {

                    $letterGrade = $grading->lgrade2;

                } else {

                    $letterGrade = $grading->lgrade1;
                }

                $student['letterGrade'] = $letterGrade;

            } else {

                $student['totalGPA'] = 0;
                $student['letterGrade'] = $grading->lgrade1;
            }


            // -----------------------------------------------------
            // Second semester remark
            // -----------------------------------------------------
            $student['remarks'] =
                $totalFailedCourses > 0
                    ? 'HAS CARRYOVER'
                    : 'PASSED ALL';


            // =====================================================
            // COMBINE FIRST + SECOND SEMESTER
            // =====================================================

            $gpaFirst = $firstData['gpa'];

            $firstFailedCourses = $firstData['totalFailedCourses'];

            $firstCourseUnits = $firstData['totalCourseUnits'];

            $firstGradePoints = $firstData['totalGradePoints'];


            // -----------------------------------------------------
            // Combined totals
            // -----------------------------------------------------
            $totalFailedCoursesCombined =
                $totalFailedCourses + $firstFailedCourses;


            $totalCourseUnitsCombined =
                $totalCourseUnits + $firstCourseUnits;


            $totalGradePointsCombined =
                $gpaPoints + $firstGradePoints;


            // -----------------------------------------------------
            // Calculate CGPA using total grade points / total units
            // -----------------------------------------------------
            if ($totalCourseUnitsCombined > 0) {

                $combinedGPA = round(
                    $totalGradePointsCombined / $totalCourseUnitsCombined,
                    2
                );

            } else {

                $combinedGPA = 0;
            }


            // -----------------------------------------------------
            // Combined remark
            // -----------------------------------------------------
            $combinedRemark =
                $combinedGPA < 1.5
                    ? 'Advised to withdraw'
                    : (
                        $totalFailedCoursesCombined > 3
                            ? 'Repeat'
                            : 'No Remark'
                    );


            // -----------------------------------------------------
            // Store combined information
            // -----------------------------------------------------
            $student['gpaFirst'] = $gpaFirst;

            $student['combinedGPA'] = $combinedGPA;

            $student['combinedRemark'] = $combinedRemark;

            $student['totalFailedCoursesCombined'] =
                $totalFailedCoursesCombined;

            $student['totalCourseUnitsCombined'] =
                $totalCourseUnitsCombined;

            $student['totalGradePointsCombined'] =
                $totalGradePointsCombined;


            // Add to student data using admission number
            $studentData[$admissionNo] = $student;
        }


        // ---------------------------------------------------------
        // If no students could be processed
        // ---------------------------------------------------------
        if (empty($studentData)) {

            return redirect()->back()->with(
                'error',
                'No student could be computed because matching First semester results were not found.'
            );
        }


        // =========================================================
        // SAVE SECOND SEMESTER COMPUTED RESULTS
        // =========================================================

        foreach ($studentData as $admissionNo => $data) {

            // -----------------------------------------------------
            // Check if this student's second semester record exists
            // -----------------------------------------------------
            $existingRecord = ResultCompute::where(
                    'admission_no',
                    $admissionNo
                )
                ->where('semester', $semester)
                ->where('session1', $acadSession)
                ->where('class', $level)
                ->where('course', $programme)
                ->first();


            if ($existingRecord) {
                continue;
            }


            // -----------------------------------------------------
            // Create new computed result
            // -----------------------------------------------------
            $compute = new \App\Models\ResultCompute();


            // Student information
            $compute->admission_no = $admissionNo;

            $compute->surname = $data['surname'] ?? '';

            $compute->first_name = $data['firstname'] ?? '';

            $compute->other_name = $data['othername'] ?? '';

            $compute->student_full_name =
                ($data['surname'] ?? '') . ' ' .
                ($data['firstname'] ?? '') . ' ' .
                ($data['othername'] ?? '');

            $compute->class = $data['class'] ?? '';

            $compute->semester = $semester;

            $compute->session1 = $acadSession;

            $compute->course = $data['coursekeep'] ?? '';

            $compute->no_of_course =
                $data['noofcoursekeep'] ?? 0;

            $compute->picture_dir =
                $data['studpicture'] ?? '';


            // -----------------------------------------------------
            // Second semester totals
            // -----------------------------------------------------
            $compute->total_course_unit =
                $data['totalUnits'] ?? 0;

            $compute->total_grade_point =
                $data['totalGradePoints'] ?? 0;

            $compute->total_failed_course =
                $data['totalFailed'] ?? 0;


            // -----------------------------------------------------
            // GPA information
            // -----------------------------------------------------
            $compute->gpa1 =
                $data['gpaFirst'] ?? 0;

            $compute->gpa =
                $data['totalGPA'] ?? 0;

            $compute->gpa2 =
                $data['totalGPA'] ?? 0;


            // -----------------------------------------------------
            // Combined CGPA
            // -----------------------------------------------------
            $compute->cgpa =
                $data['combinedGPA'] ?? 0;


            // -----------------------------------------------------
            // Combined totals
            // -----------------------------------------------------
            $compute->all_total_failed_course =
                $data['totalFailedCoursesCombined'] ?? 0;

            $compute->all_total_course_unit =
                $data['totalCourseUnitsCombined'] ?? 0;

            $compute->all_total_grade_point =
                $data['totalGradePointsCombined'] ?? 0;


            // -----------------------------------------------------
            // Failed course remarks
            // -----------------------------------------------------
            $compute->failed_course =
                !empty($data['failedRemarks'])
                    ? implode(', ', $data['failedRemarks'])
                    : '';


            $compute->remark =
                $data['remarks'] ?? 'PASSED ALL';

            $compute->total_remark =
                $data['combinedRemark'] ?? 'PASSED ALL';


            // -----------------------------------------------------
            // Store individual course data
            // -----------------------------------------------------
            if (!empty($data['courses'])) {

                foreach ($data['courses'] as $i => $course) {

                    $col = $i + 1;

                    if ($col > 19) {
                        break;
                    }


                    $unit =
                        $course['courseUnit'] ?? 0;

                    $score =
                        $course['examScore'] ?? 0;

                    $gradePoint = 0;

                    $letterGrade = 'F';


                    // Determine grade point
                    foreach ($grades as $grade) {

                        if (
                            $score >= $grade['min'] &&
                            $score <= $grade['max']
                        ) {

                            $gradePoint =
                                $grade['unit'];

                            $letterGrade =
                                $grade['letter_grade'];

                            break;
                        }
                    }


                    $compute["subject{$col}"] =
                        $course['subjectTitle'] ?? '';

                    $compute["score{$col}"] =
                        $score;

                    $compute["unit{$col}"] =
                        $unit;

                    $compute["subjectgrade{$col}"] =
                        $letterGrade;

                    $compute["ctitle{$col}"] =
                        $course['courseTitle'] ?? '';

                    $compute["ctotal{$col}"] =
                        $unit * $gradePoint;
                }
            }


            // -----------------------------------------------------
            // Store failed courses
            // -----------------------------------------------------
            if (!empty($data['failedRemarks'])) {

                foreach ($data['failedRemarks'] as $i => $fail) {

                    if ($i < 15) {

                        $compute[
                            'carryover' . ($i + 1)
                        ] = $fail;
                    }
                }
            }


            // -----------------------------------------------------
            // Serial number
            // -----------------------------------------------------
            $compute->sn = $compute->getConnection()
                ->table($compute->getTable())
                ->where('semester', $semester)
                ->where('session1', $acadSession)
                ->where('class', $level)
                ->where('course', $programme)
                ->count() + 1;


            // -----------------------------------------------------
            // Save
            // -----------------------------------------------------
            $compute->save();
        }


        // =========================================================
        // LOG ACTIVITY
        // =========================================================

        if (auth()->check()) {

            \App\Models\LogActivity::create([
                'user_id' => auth()->id(),
                'ip_address' => request()->ip(),
                'activity' =>
                    "Student results for {$acadSession} {$programme} {$level} {$semester} computed by "
                    . auth()->user()->last_name . ' '
                    . auth()->user()->first_name,
                'activity_date' => now(),
            ]);
        }


        // ---------------------------------------------------------
        // Return
        // ---------------------------------------------------------
        return redirect()
            ->route('result-compute')
            ->with(
                'success',
                'Result Computed Successfully.'
            );

    } catch (\Throwable $e) {

        // ---------------------------------------------------------
        // Log error
        // ---------------------------------------------------------
        \Log::error(
            'Second semester 100-level result computation failed.',
            [
                'session' => $acadSession,
                'programme' => $programme,
                'level' => $level,
                'semester' => $semester,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]
        );


        return redirect()
            ->back()
            ->with(
                'error',
                'An error occurred while computing the result. Please check the log for details.'
            );
    }
}

    public function firstSemester200($acadSession, $programme, $level, $semester, Request $request)
    {
        $collegeInfo = AdministratorControl::first();

        // Check if result already computed
        $resultComputeExists = ResultCompute::where('semester', $semester)
            ->where('class', $level)
            ->where('session1', $acadSession)
            ->where('course', $programme)
            ->exists();

        if ($resultComputeExists) {
            return redirect()->back()->with('error', 'The result has been computed already. You can either preview, or delete and recompute.');
        }

        //----Get total course unit--------
        $courseUnitTotal = Course::where('course', $programme)
        ->where('semester', $semester)
        ->where('level', $level)
        ->sum('course_unit');

        // Retrieve student results
        $results = Result::where('semester', $semester)
            ->where('class', $level)
            ->where('session1', $acadSession)
            ->where('course', $programme)
            ->get();

        $totalStudent  = $results->count();
        

        if ($results->isEmpty()) {
            return redirect()->back()->with('error', 'The result is unavailable at the moment, please enter the results.');
        }

        $grading = GradingSystem::first();

        // Define grading structure
        $grades = [
            ['min' => $grading->grade01, 'max' => $grading->grade02, 'unit' => $grading->unit01, 'letter_grade' => $grading->lgrade1],
            ['min' => $grading->grade11, 'max' => $grading->grade12, 'unit' => $grading->unit02, 'letter_grade' => $grading->lgrade2],
            ['min' => $grading->grade21, 'max' => $grading->grade22, 'unit' => $grading->unit03, 'letter_grade' => $grading->lgrade3],
            ['min' => $grading->grade31, 'max' => $grading->grade32, 'unit' => $grading->unit04, 'letter_grade' => $grading->lgrade4],
            ['min' => $grading->grade41, 'max' => $grading->grade42, 'unit' => $grading->unit05, 'letter_grade' => $grading->lgrade5],
            ['min' => $grading->grade51, 'max' => $grading->grade52, 'unit' => $grading->unit06, 'letter_grade' => $grading->lgrade6],
        ];

        // Initialize studentData
        $studentData = [];

        foreach ($results as $index => $result) {
            $totalPassedCourses = 0;
            $totalFailedCourses = 0;
            $totalCourseUnits = 0;
            $gpaPoints = 0;
            $failedTitles = [];

            // Build student info
            $studentData[$index] = [
                'stuno' => $result->admission_no,
                'stusurname' => $result->surname . ' ' . $result->firstname . ' ' . $result->othername,
                'surname' => $result->surname,
                'firstname' => $result->first_name,
                'othername' => $result->other_name,
                'class' => $result->class,
                'noofcoursekeep' => $result->no_of_course,
                'studpicture' => $result->picture_dir,
                'coursekeep' => $result->course,
                'courses' => [],
            ];

            // Loop through up to 15 courses
            for ($i = 0; $i < 15; $i++) {
                $scoreField = 'score' . ($i + 1);
                $unitField = 'unit' . ($i + 1);
                $titleField = 'ctitle' . ($i + 1);
                $subjectField = 'subject'. ($i + 1);

                $examScore = $result->$scoreField ?? 0;
                $courseUnit = (int) $result->$unitField ?? 0;
                $courseTitle = trim($result->$titleField ?? '');
                $subjectTitle = trim($result->$subjectField ?? '');

                // Save raw scores and titles
                $studentData[$index]['courses'][$i] = [
                    'subjectTitle' => $subjectTitle,
                    'courseTitle' => $courseTitle,
                    'courseUnit' => $courseUnit,
                    'examScore' => $examScore,
                    'grade' => 'F',  // Default grade if score is less than 50
                ];

                if (empty($courseTitle)) {
                    continue;
                }

                // $totalCourseUnits += $courseUnit;
                $totalCourseUnits = $courseUnitTotal;
                // Grade computation
                $gradeUnit = 0;
                $letter = 'F';
                foreach ($grades as $grade) {
                    if ($examScore >= $grade['min'] && $examScore <= $grade['max']) {
                        $gradeUnit = $grade['unit'];
                        $letter = $grade['letter_grade'];
                        break;
                    }
                }

                if ($examScore >= 50) {
                    $totalPassedCourses++;
                    $gpaPoints += $courseUnit * $gradeUnit;
                } else {
                    if ($examScore > 0) {
                        $failedTitles[] = $courseTitle;
                        $totalFailedCourses++;
                    }
                }

                // Assign grade to the course
                $studentData[$index]['courses'][$i]['grade'] = $letter;
            }

            $studentData[$index]['totalPassed'] = $totalPassedCourses;
            $studentData[$index]['totalFailed'] = $totalFailedCourses;
            $studentData[$index]['totalUnits'] = $totalCourseUnits;
            $studentData[$index]['failedRemarks'] = $failedTitles;
            $studentData[$index]['totalGradePoints'] = $gpaPoints;

            // GPA & Letter Grade
            if ($totalCourseUnits > 0) {
                $gpa = $gpaPoints / $totalCourseUnits;
                $studentData[$index]['totalGPA'] = round($gpa, 2);

                if ($gpa >= $grading->grade51) {
                    $letterGrade = $grading->lgrade6;
                } elseif ($gpa >= $grading->grade41) {
                    $letterGrade = $grading->lgrade5;
                } elseif ($gpa >= $grading->grade31) {
                    $letterGrade = $grading->lgrade4;
                } elseif ($gpa >= $grading->grade21) {
                    $letterGrade = $grading->lgrade3;
                } elseif ($gpa >= $grading->grade11) {
                    $letterGrade = $grading->lgrade2;
                } else {
                    $letterGrade = $grading->lgrade1;
                }

                $studentData[$index]['letterGrade'] = $letterGrade;
            }

            $studentData[$index]['remarks'] = $totalFailedCourses > 0 ? 'HAS CARRYOVER' : 'PASSED ALL';
        }

        // Paginate and get current student data
        $page = $request->query('page', 1);  // Get the current page or default to page 1
        $resultsPerPage = 1;  // This can be adjusted depending on how many results you want per page

        $paginatedResults = Result::where('semester', $semester)
            ->where('class', $level)
            ->where('session1', $acadSession)
            ->where('course', $programme)
            ->paginate($resultsPerPage);

        $total = $paginatedResults->total(); // Get the total number of records
        //---save results to db-----
        foreach ($studentData as $index => $data) {
            $compute = new \App\Models\ResultCompute();
        
            $compute->admission_no = $data['stuno'] ?? '';
            $compute->surname = $data['surname'] ?? '';
            $compute->first_name = $data['firstname'] ?? '';
            $compute->other_name = $data['othername'] ?? '';
            $compute->student_full_name = $data['surname'] . ' ' . $data['firstname'] . ' ' . $data['othername'];
            $compute->class = $data['class'] ?? '';
            $compute->semester = $semester;
            $compute->session1 = $acadSession;
            $compute->course = $data['coursekeep'] ?? '';
            $compute->no_of_course = $data['noofcoursekeep'] ?? 0;
            $compute->picture_dir = $data['studpicture'] ?? '';
            $compute->gpa = $data['totalGPA'] ?? 0;
            $compute->total_grade_point = $data['totalGradePoints'] ?? 0;
            $compute->total_course_unit = $data['totalUnits'] ?? 0;
            $compute->total_failed_course = $data['totalFailed'] ?? 0;
            $compute->failed_course = !empty($data['failedRemarks']) ? implode(', ', $data['failedRemarks']) : '';
            $compute->remark = $data['remarks'] ?? 'PASSED ALL';
        
            if (!empty($data['courses'])) {
                foreach ($data['courses'] as $i => $course) {
                    $col = $i + 1;
                    if ($col > 19) break;
        
                    $unit = $course['courseUnit'] ?? 0;
                    $score = $course['examScore'] ?? 0;
                    $gradePoint = 0;
                    $letterGrade = 'F';
        
                    // Determine grade and point based on grading scheme
                    foreach ($grades as $grade) {
                        if ($score >= $grade['min'] && $score <= $grade['max']) {
                            $gradePoint = $grade['unit'];
                            $letterGrade = $grade['letter_grade'];
                            break;
                        }
                    }
        
                    $compute["subject{$col}"] = $course['subjectTitle'] ?? '';
                    $compute["score{$col}"] = $score;
                    $compute["unit{$col}"] = $unit;
                    $compute["subjectgrade{$col}"] = $letterGrade ?? '';
                    $compute["ctitle{$col}"] = $course['courseTitle'] ?? '';
                    $compute["ctotal{$col}"] = $unit * $gradePoint;
                }
            }
        
            if (!empty($data['failedRemarks'])) {
                foreach ($data['failedRemarks'] as $i => $fail) {
                    if ($i < 15) {
                        $compute["carryover" . ($i + 1)] = $fail;
                    }
                }
            }
            $compute->sn = $index + 1;
            $compute->save();  

        }
        //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => "Student results for {$acadSession} {$programme} {$level} {$semester} computed by " . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }
        return redirect()->route('result-compute')->with('success' , 'Result Computed Successfuly.');
        
    }

        public function secondSemester200($acadSession, $programme, $level, $semester, Request $request)
    {
        try {
            Log::info('Starting second semester 200-level result computation...', [
                'session' => $acadSession,
                'programme' => $programme,
                'level' => $level,
                'semester' => $semester,
            ]);
    
            $collegeInfo = AdministratorControl::first();
    
            // ---------------------------------------------------------
            // Check if second semester result has already been computed
            // ---------------------------------------------------------
            $resultComputeExists = ResultCompute::where('semester', $semester)
                ->where('class', $level)
                ->where('session1', $acadSession)
                ->where('course', $programme)
                ->exists();
    
            if ($resultComputeExists) {
                return redirect()->back()->with(
                    'error',
                    'The result has been computed already. You can either preview, or delete and recompute.'
                );
            }
    
            // ---------------------------------------------------------
            // Total course units for second semester
            // ---------------------------------------------------------
            $courseUnitTotal = Course::where('course', $programme)
                ->where('semester', $semester)
                ->where('level', $level)
                ->sum('course_unit');
    
            // ---------------------------------------------------------
            // Get FIRST semester computed results
            // ---------------------------------------------------------
            $stdGpaFirst = ResultCompute::where('semester', 'First')
                ->where('class', $level)
                ->where('session1', $acadSession)
                ->where('course', $programme)
                ->get();
    
            if ($stdGpaFirst->isEmpty()) {
                return redirect()->back()->with(
                    'error',
                    'The First semester results are not available.'
                );
            }
    
            // ---------------------------------------------------------
            // Index first semester data by admission number
            // ---------------------------------------------------------
            $firstSemesterData = [];
    
            foreach ($stdGpaFirst as $firstResult) {
    
                $admissionNo = trim((string) $firstResult->admission_no);
    
                if ($admissionNo === '') {
                    continue;
                }
    
                $firstSemesterData[$admissionNo] = [
                    'gpa' => (float) ($firstResult->gpa ?? 0),
                    'totalFailedCourses' => (int) ($firstResult->total_failed_course ?? 0),
                    'totalCourseUnits' => (float) ($firstResult->total_course_unit ?? 0),
                    'totalGradePoints' => (float) ($firstResult->total_grade_point ?? 0),
                ];
            }
    
            // ---------------------------------------------------------
            // Get second semester results
            // ---------------------------------------------------------
            $results = Result::where('semester', $semester)
                ->where('class', $level)
                ->where('session1', $acadSession)
                ->where('course', $programme)
                ->get();
    
            if ($results->isEmpty()) {
                return redirect()->back()->with(
                    'error',
                    'The result is unavailable at the moment, please enter the results.'
                );
            }
    
            $grading = GradingSystem::first();
    
            if (!$grading) {
                return redirect()->back()->with(
                    'error',
                    'The grading system has not been configured.'
                );
            }
    
            // ---------------------------------------------------------
            // Grading structure
            // ---------------------------------------------------------
            $grades = [
                [
                    'min' => $grading->grade01,
                    'max' => $grading->grade02,
                    'unit' => $grading->unit01,
                    'letter_grade' => $grading->lgrade1
                ],
                [
                    'min' => $grading->grade11,
                    'max' => $grading->grade12,
                    'unit' => $grading->unit02,
                    'letter_grade' => $grading->lgrade2
                ],
                [
                    'min' => $grading->grade21,
                    'max' => $grading->grade22,
                    'unit' => $grading->unit03,
                    'letter_grade' => $grading->lgrade3
                ],
                [
                    'min' => $grading->grade31,
                    'max' => $grading->grade32,
                    'unit' => $grading->unit04,
                    'letter_grade' => $grading->lgrade4
                ],
                [
                    'min' => $grading->grade41,
                    'max' => $grading->grade42,
                    'unit' => $grading->unit05,
                    'letter_grade' => $grading->lgrade5
                ],
                [
                    'min' => $grading->grade51,
                    'max' => $grading->grade52,
                    'unit' => $grading->unit06,
                    'letter_grade' => $grading->lgrade6
                ],
            ];
    
            $studentData = [];
    
            // =========================================================
            // CALCULATE SECOND SEMESTER
            // =========================================================
            foreach ($results as $result) {
    
                $admissionNo = trim((string) $result->admission_no);
    
                // -----------------------------------------------------
                // Make sure first semester exists for this student
                // -----------------------------------------------------
                if (!isset($firstSemesterData[$admissionNo])) {
    
                    Log::warning('First semester result not found for student.', [
                        'admission_no' => $admissionNo,
                        'session' => $acadSession,
                        'programme' => $programme,
                        'level' => $level,
                    ]);
    
                    // Do not allow missing first semester to become GPA 0
                    continue;
                }
    
                $firstData = $firstSemesterData[$admissionNo];
    
                $totalPassedCourses = 0;
                $totalFailedCourses = 0;
                $totalCourseUnits = 0;
                $gpaPoints = 0;
                $failedTitles = [];
                $courses = [];
    
                // -----------------------------------------------------
                // Process up to 15 courses
                // -----------------------------------------------------
                for ($i = 0; $i < 15; $i++) {
    
                    $scoreField = 'score' . ($i + 1);
                    $unitField = 'unit' . ($i + 1);
                    $titleField = 'ctitle' . ($i + 1);
                    $subjectField = 'subject' . ($i + 1);
    
                    $examScore = $result->$scoreField ?? 0;
                    $courseUnit = (int) ($result->$unitField ?? 0);
                    $courseTitle = trim($result->$titleField ?? '');
                    $subjectTitle = trim($result->$subjectField ?? '');
    
                    if (empty($courseTitle)) {
                        continue;
                    }
    
                    // Add actual course unit
                    $totalCourseUnits += $courseUnit;
    
                    $gradeUnit = 0;
                    $letter = 'F';
    
                    foreach ($grades as $grade) {
    
                        if (
                            $examScore >= $grade['min'] &&
                            $examScore <= $grade['max']
                        ) {
                            $gradeUnit = $grade['unit'];
                            $letter = $grade['letter_grade'];
                            break;
                        }
                    }
    
                    $courseGradePoint = $courseUnit * $gradeUnit;
    
                    if ($examScore >= 50) {
    
                        $totalPassedCourses++;
                        $gpaPoints += $courseGradePoint;
    
                    } else {
    
                        if ($examScore > 0) {
                            $failedTitles[] = $courseTitle;
                            $totalFailedCourses++;
                        }
                    }
    
                    $courses[] = [
                        'subjectTitle' => $subjectTitle,
                        'courseTitle' => $courseTitle,
                        'courseUnit' => $courseUnit,
                        'examScore' => $examScore,
                        'grade' => $letter,
                        'gradePoint' => $courseGradePoint,
                    ];
                }
    
                // -----------------------------------------------------
                // Second semester GPA
                // -----------------------------------------------------
                $gpa = $totalCourseUnits > 0
                    ? ($gpaPoints / $totalCourseUnits)
                    : 0;
    
                $gpa = round($gpa, 2);
    
                // -----------------------------------------------------
                // Combined first + second semester
                // -----------------------------------------------------
                $totalFailedCoursesCombined =
                    $totalFailedCourses +
                    $firstData['totalFailedCourses'];
    
                $totalCourseUnitsCombined =
                    $totalCourseUnits +
                    $firstData['totalCourseUnits'];
    
                $totalGradePointsCombined =
                    $gpaPoints +
                    $firstData['totalGradePoints'];
    
                // -----------------------------------------------------
                // Weighted CGPA
                // -----------------------------------------------------
                $combinedGPA = $totalCourseUnitsCombined > 0
                    ? round(
                        $totalGradePointsCombined / $totalCourseUnitsCombined,
                        2
                    )
                    : 0;
    
                // -----------------------------------------------------
                // Combined remark
                // -----------------------------------------------------
                $combinedRemark = $combinedGPA < 1.5
                    ? 'Advised to withdraw'
                    : (
                        $totalFailedCoursesCombined > 3
                            ? 'Repeat'
                            : 'No Remark'
                    );
    
                $studentData[$admissionNo] = [
                    'stuno' => $admissionNo,
                    'stusurname' => trim(
                        $result->surname . ' ' .
                        $result->first_name . ' ' .
                        $result->other_name
                    ),
                    'surname' => $result->surname,
                    'firstname' => $result->first_name,
                    'othername' => $result->other_name,
                    'class' => $result->class,
                    'noofcoursekeep' => $result->no_of_course,
                    'studpicture' => $result->picture_dir,
                    'coursekeep' => $result->course,
                    'courses' => $courses,
    
                    'totalPassed' => $totalPassedCourses,
                    'totalFailed' => $totalFailedCourses,
                    'totalUnits' => $totalCourseUnits,
                    'totalGradePoints' => $gpaPoints,
                    'failedRemarks' => $failedTitles,
    
                    'totalGPA' => $gpa,
    
                    'firstGPA' => $firstData['gpa'],
    
                    'combinedGPA' => $combinedGPA,
                    'combinedFailed' => $totalFailedCoursesCombined,
                    'combinedUnits' => $totalCourseUnitsCombined,
                    'combinedGradePoints' => $totalGradePointsCombined,
                    'combinedRemark' => $combinedRemark,
    
                    'remarks' => $totalFailedCourses > 0
                        ? 'HAS CARRYOVER'
                        : 'PASSED ALL',
                ];
            }
    
            // =========================================================
            // SAVE RESULTS
            // =========================================================
            
                $serialNumber = 1;

                foreach ($studentData as $index => $data) {
    
                $existingRecord = ResultCompute::where('admission_no', $data['stuno'])
                    ->where('semester', $semester)
                    ->where('session1', $acadSession)
                    ->where('class', $level)
                    ->where('course', $programme)
                    ->exists();
    
                if ($existingRecord) {
                    continue;
                }
    
                $compute = new ResultCompute();
    
                $compute->admission_no = $data['stuno'];
                $compute->surname = $data['surname'] ?? '';
                $compute->first_name = $data['firstname'] ?? '';
                $compute->other_name = $data['othername'] ?? '';
    
                $compute->student_full_name = trim(
                    ($data['surname'] ?? '') . ' ' .
                    ($data['firstname'] ?? '') . ' ' .
                    ($data['othername'] ?? '')
                );
    
                $compute->class = $data['class'] ?? '';
                $compute->semester = $semester;
                $compute->session1 = $acadSession;
                $compute->course = $data['coursekeep'] ?? '';
                $compute->no_of_course = $data['noofcoursekeep'] ?? 0;
                $compute->picture_dir = $data['studpicture'] ?? '';
    
                // Second semester
                $compute->total_course_unit = $data['totalUnits'];
                $compute->total_grade_point = $data['totalGradePoints'];
                $compute->total_failed_course = $data['totalFailed'];
    
                // First and second semester GPA
                $compute->gpa1 = $data['firstGPA'];
                $compute->gpa = $data['totalGPA'];
                $compute->gpa2 = $data['totalGPA'];
    
                // Cumulative
                $compute->cgpa = $data['combinedGPA'];
    
                $compute->all_total_failed_course = $data['combinedFailed'];
                $compute->all_total_course_unit = $data['combinedUnits'];
                $compute->all_total_grade_point = $data['combinedGradePoints'];
    
                $compute->failed_course = !empty($data['failedRemarks'])
                    ? implode(', ', $data['failedRemarks'])
                    : '';
    
                $compute->remark = $data['remarks'];
                $compute->total_remark = $data['combinedRemark'];
    
                // -----------------------------------------------------
                // Save courses
                // -----------------------------------------------------
                foreach ($data['courses'] as $i => $course) {
    
                    $col = $i + 1;
    
                    if ($col > 19) {
                        break;
                    }
    
                    $compute["subject{$col}"] =
                        $course['subjectTitle'] ?? '';
    
                    $compute["score{$col}"] =
                        $course['examScore'] ?? 0;
    
                    $compute["unit{$col}"] =
                        $course['courseUnit'] ?? 0;
    
                    $compute["subjectgrade{$col}"] =
                        $course['grade'] ?? 'F';
    
                    $compute["ctitle{$col}"] =
                        $course['courseTitle'] ?? '';
    
                    $compute["ctotal{$col}"] =
                        $course['gradePoint'] ?? 0;
                }
    
                // -----------------------------------------------------
                // Save carryovers
                // -----------------------------------------------------
                if (!empty($data['failedRemarks'])) {
    
                    foreach ($data['failedRemarks'] as $i => $fail) {
    
                        if ($i < 15) {
                            $compute["carryover" . ($i + 1)] = $fail;
                        }
                    }
                }
    
                $compute->sn = $serialNumber++;
    
                $compute->save();
            }
    
            // ---------------------------------------------------------
            // Log activity
            // ---------------------------------------------------------
            if (auth()->check()) {
    
                \App\Models\LogActivity::create([
                    'user_id' => auth()->id(),
                    'ip_address' => request()->ip(),
                    'activity' => "Student results for {$acadSession} {$programme} {$level} {$semester} computed by " .
                        auth()->user()->last_name . ' ' .
                        auth()->user()->first_name,
                    'activity_date' => now(),
                ]);
            }
    
            return redirect()
                ->route('result-compute')
                ->with('success', 'Result Computed Successfully.');
    
        } catch (\Throwable $e) {
    
            Log::error('Second semester 200-level result computation failed.', [
                'session' => $acadSession,
                'programme' => $programme,
                'level' => $level,
                'semester' => $semester,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
    
            return redirect()
                ->back()
                ->with('error', 'An error occurred while computing the result. Please check the log and try again.');
        }
    }
    
     public function firstSemester300($acadSession, $programme, $level, $semester, Request $request)
    {
        $collegeInfo = AdministratorControl::first();

        // Check if result already computed
        $resultComputeExists = ResultCompute::where('semester', $semester)
            ->where('class', $level)
            ->where('session1', $acadSession)
            ->where('course', $programme)
            ->exists();

        if ($resultComputeExists) {
            return redirect()->back()->with('error', 'The result has been computed already. You can either preview, or delete and recompute.');
        }

        //----Get total course unit--------
        $courseUnitTotal = Course::where('course', $programme)
        ->where('semester', $semester)
        ->where('level', $level)
        ->sum('course_unit');

        // Retrieve student results
        $results = Result::where('semester', $semester)
            ->where('class', $level)
            ->where('session1', $acadSession)
            ->where('course', $programme)
            ->get();

        $totalStudent  = $results->count();
        

        if ($results->isEmpty()) {
            return redirect()->back()->with('error', 'The result is unavailable at the moment, please enter the results.');
        }

        $grading = GradingSystem::first();

        // Define grading structure
        $grades = [
            ['min' => $grading->grade01, 'max' => $grading->grade02, 'unit' => $grading->unit01, 'letter_grade' => $grading->lgrade1],
            ['min' => $grading->grade11, 'max' => $grading->grade12, 'unit' => $grading->unit02, 'letter_grade' => $grading->lgrade2],
            ['min' => $grading->grade21, 'max' => $grading->grade22, 'unit' => $grading->unit03, 'letter_grade' => $grading->lgrade3],
            ['min' => $grading->grade31, 'max' => $grading->grade32, 'unit' => $grading->unit04, 'letter_grade' => $grading->lgrade4],
            ['min' => $grading->grade41, 'max' => $grading->grade42, 'unit' => $grading->unit05, 'letter_grade' => $grading->lgrade5],
            ['min' => $grading->grade51, 'max' => $grading->grade52, 'unit' => $grading->unit06, 'letter_grade' => $grading->lgrade6],
        ];

        // Initialize studentData
        $studentData = [];

        foreach ($results as $index => $result) {
            $totalPassedCourses = 0;
            $totalFailedCourses = 0;
            $totalCourseUnits = 0;
            $gpaPoints = 0;
            $failedTitles = [];

            // Build student info
            $studentData[$index] = [
                'stuno' => $result->admission_no,
                'stusurname' => $result->surname . ' ' . $result->firstname . ' ' . $result->othername,
                'surname' => $result->surname,
                'firstname' => $result->first_name,
                'othername' => $result->other_name,
                'class' => $result->class,
                'noofcoursekeep' => $result->no_of_course,
                'studpicture' => $result->picture_dir,
                'coursekeep' => $result->course,
                'courses' => [],
            ];

            // Loop through up to 15 courses
            for ($i = 0; $i < 15; $i++) {
                $scoreField = 'score' . ($i + 1);
                $unitField = 'unit' . ($i + 1);
                $titleField = 'ctitle' . ($i + 1);
                $subjectField = 'subject'. ($i + 1);

                $examScore = $result->$scoreField ?? 0;
                $courseUnit = (int) $result->$unitField ?? 0;
                $courseTitle = trim($result->$titleField ?? '');
                $subjectTitle = trim($result->$subjectField ?? '');

                // Save raw scores and titles
                $studentData[$index]['courses'][$i] = [
                    'subjectTitle' => $subjectTitle,
                    'courseTitle' => $courseTitle,
                    'courseUnit' => $courseUnit,
                    'examScore' => $examScore,
                    'grade' => 'F',  // Default grade if score is less than 50
                ];

                if (empty($courseTitle)) {
                    continue;
                }

                // $totalCourseUnits += $courseUnit;
                $totalCourseUnits = $courseUnitTotal;

                // Grade computation
                $gradeUnit = 0;
                $letter = 'F';
                foreach ($grades as $grade) {
                    if ($examScore >= $grade['min'] && $examScore <= $grade['max']) {
                        $gradeUnit = $grade['unit'];
                        $letter = $grade['letter_grade'];
                        break;
                    }
                }

                if ($examScore >= 50) {
                    $totalPassedCourses++;
                    $gpaPoints += $courseUnit * $gradeUnit;
                } else {
                    if ($examScore > 0) {
                        $failedTitles[] = $courseTitle;
                        $totalFailedCourses++;
                    }
                }

                // Assign grade to the course
                $studentData[$index]['courses'][$i]['grade'] = $letter;
            }

            $studentData[$index]['totalPassed'] = $totalPassedCourses;
            $studentData[$index]['totalFailed'] = $totalFailedCourses;
            $studentData[$index]['totalUnits'] = $totalCourseUnits;
            $studentData[$index]['failedRemarks'] = $failedTitles;
            $studentData[$index]['totalGradePoints'] = $gpaPoints;

            // GPA & Letter Grade
            if ($totalCourseUnits > 0) {
                $gpa = $gpaPoints / $totalCourseUnits;
                $studentData[$index]['totalGPA'] = round($gpa, 2);

                if ($gpa >= $grading->grade51) {
                    $letterGrade = $grading->lgrade6;
                } elseif ($gpa >= $grading->grade41) {
                    $letterGrade = $grading->lgrade5;
                } elseif ($gpa >= $grading->grade31) {
                    $letterGrade = $grading->lgrade4;
                } elseif ($gpa >= $grading->grade21) {
                    $letterGrade = $grading->lgrade3;
                } elseif ($gpa >= $grading->grade11) {
                    $letterGrade = $grading->lgrade2;
                } else {
                    $letterGrade = $grading->lgrade1;
                }

                $studentData[$index]['letterGrade'] = $letterGrade;
            }

            $studentData[$index]['remarks'] = $totalFailedCourses > 0 ? 'HAS CARRYOVER' : 'PASSED ALL';
        }

        // Paginate and get current student data
        $page = $request->query('page', 1);  // Get the current page or default to page 1
        $resultsPerPage = 1;  // This can be adjusted depending on how many results you want per page

        $paginatedResults = Result::where('semester', $semester)
            ->where('class', $level)
            ->where('session1', $acadSession)
            ->where('course', $programme)
            ->paginate($resultsPerPage);

        $total = $paginatedResults->total(); // Get the total number of records
        //---save results to db-----
        foreach ($studentData as $index => $data) {
            $compute = new \App\Models\ResultCompute();
        
            $compute->admission_no = $data['stuno'] ?? '';
            $compute->surname = $data['surname'] ?? '';
            $compute->first_name = $data['firstname'] ?? '';
            $compute->other_name = $data['othername'] ?? '';
            $compute->student_full_name = $data['surname'] . ' ' . $data['firstname'] . ' ' . $data['othername'];
            $compute->class = $data['class'] ?? '';
            $compute->semester = $semester;
            $compute->session1 = $acadSession;
            $compute->course = $data['coursekeep'] ?? '';
            $compute->no_of_course = $data['noofcoursekeep'] ?? 0;
            $compute->picture_dir = $data['studpicture'] ?? '';
            $compute->gpa = $data['totalGPA'] ?? 0;
            $compute->total_grade_point = $data['totalGradePoints'] ?? 0;
            $compute->total_course_unit = $data['totalUnits'] ?? 0;
            $compute->total_failed_course = $data['totalFailed'] ?? 0;
            $compute->failed_course = !empty($data['failedRemarks']) ? implode(', ', $data['failedRemarks']) : '';
            $compute->remark = $data['remarks'] ?? 'PASSED ALL';
        
            if (!empty($data['courses'])) {
                foreach ($data['courses'] as $i => $course) {
                    $col = $i + 1;
                    if ($col > 19) break;
        
                    $unit = $course['courseUnit'] ?? 0;
                    $score = $course['examScore'] ?? 0;
                    $gradePoint = 0;
                    $letterGrade = 'F';
        
                    // Determine grade and point based on grading scheme
                    foreach ($grades as $grade) {
                        if ($score >= $grade['min'] && $score <= $grade['max']) {
                            $gradePoint = $grade['unit'];
                            $letterGrade = $grade['letter_grade'];
                            break;
                        }
                    }
        
                    $compute["subject{$col}"] = $course['subjectTitle'] ?? '';
                    $compute["score{$col}"] = $score;
                    $compute["unit{$col}"] = $unit;
                    $compute["subjectgrade{$col}"] = $letterGrade ?? '';
                    $compute["ctitle{$col}"] = $course['courseTitle'] ?? '';
                    $compute["ctotal{$col}"] = $unit * $gradePoint;
                }
            }
        
            if (!empty($data['failedRemarks'])) {
                foreach ($data['failedRemarks'] as $i => $fail) {
                    if ($i < 15) {
                        $compute["carryover" . ($i + 1)] = $fail;
                    }
                }
            }
            $compute->sn = $index + 1;
            $compute->save();  

        }
        //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => "Student results for {$acadSession} {$programme} {$level} {$semester} computed by " . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }
        return redirect()->route('result-compute')->with('success' , 'Result Computed Successfuly.');
        
    }


 
        
       
    
        /**
         * Second-semester result computation using the programme curriculum.
         * Earlier semester grade points are recalculated from original score records;
         * previously saved (possibly incorrect) cumulative units are not used.
         */


// Standalone method snippet; paste only the method into the ResultController class.

 public function secondSemester300($acadSession, $programme, $level, $semester, Request $request)
        {
            try {
                $level = (string) $level;
                $semester = ucfirst(strtolower(trim((string) $semester)));
                if ($semester !== 'Second') {
                    throw new \RuntimeException('This method is for Second semester only.');
                }
    
                $programmeInfo = CourseStudy::where('dept_name', $programme)->first();
                $duration = (int) ($programmeInfo->dept_duration ?? 0);
                if (!in_array($duration, [2, 3], true)) {
                    throw new \RuntimeException('Unsupported or missing programme duration.');
                }
                // Two-year programmes finish at 200; three-year programmes finish at 300.
                // Retain the method name for compatibility with existing routes/callers.
                $finalLevel = $duration === 2 ? '200' : '300';
                if ($level !== $finalLevel) {
                    throw new \RuntimeException(
                        "For a {$duration}-year programme, final computation must use {$finalLevel} level Second semester."
                    );
                }
                $levels = $duration === 3 ? ['100', '200', '300'] : ['100', '200'];
                $semesters = ['First', 'Second'];
    
                if (ResultCompute::where('course', $programme)
                    ->where('session1', $acadSession)
                    ->where('class', $level)
                    ->where('semester', 'Second')
                    ->exists()) {
                    return redirect()->back()->with(
                        'error',
                        "{$finalLevel} level Second semester has already been computed. Preview it or delete it before recomputing."
                    );
                }
    
                $grading = GradingSystem::first();
                if (!$grading) {
                    throw new \RuntimeException('The grading system has not been configured.');
                }
                $grades = [
                    ['min' => $grading->grade01, 'max' => $grading->grade02, 'point' => $grading->unit01, 'letter' => $grading->lgrade1],
                    ['min' => $grading->grade11, 'max' => $grading->grade12, 'point' => $grading->unit02, 'letter' => $grading->lgrade2],
                    ['min' => $grading->grade21, 'max' => $grading->grade22, 'point' => $grading->unit03, 'letter' => $grading->lgrade3],
                    ['min' => $grading->grade31, 'max' => $grading->grade32, 'point' => $grading->unit04, 'letter' => $grading->lgrade4],
                    ['min' => $grading->grade41, 'max' => $grading->grade42, 'point' => $grading->unit05, 'letter' => $grading->lgrade5],
                    ['min' => $grading->grade51, 'max' => $grading->grade52, 'point' => $grading->unit06, 'letter' => $grading->lgrade6],
                ];
    
                // Ignore spaces/case differences in course codes (GHT 204 = GHT204).
                // Only use this normalized value for matching, not for display/storage.
                $normalize = static function ($code) {
                    return strtoupper(preg_replace('/\\s+/', '', trim((string) $code)));
                };
    
                // Fetch official curriculum once for every semester in this programme.
                $curriculum = [];
                $curriculumUnits = [];
                foreach ($levels as $lvl) {
                    foreach ($semesters as $sem) {
                        $key = $lvl . ':' . $sem;
                        $rows = Course::where('course', $programme)
                            ->where('level', $lvl)
                            ->where('semester', $sem)
                            ->get();
                        if ($rows->isEmpty()) {
                            throw new \RuntimeException("Curriculum missing for {$lvl} {$sem} semester.");
                        }
                        $curriculum[$key] = [];
                        $curriculumUnits[$key] = 0.0;
                        foreach ($rows as $course) {
                            $code = $normalize($course->course_code);
                            $unit = (float) $course->course_unit;
                            if ($code === '' || $unit <= 0 || isset($curriculum[$key][$code])) {
                                throw new \RuntimeException("Invalid/duplicate curriculum course in {$lvl} {$sem} semester: {$code}.");
                            }
                            $curriculum[$key][$code] = [
                                'code' => trim((string) $course->course_code),
                                'subject' => (string) $course->course_title,
                                'unit' => $unit,
                            ];
                            $curriculumUnits[$key] += $unit;
                        }
                        if (count($curriculum[$key]) > 19) {
                            throw new \RuntimeException("{$lvl} {$sem} curriculum exceeds the 19 course columns in result_computes.");
                        }
                    }
                }
    
                // Fetch original result entry (not result_computes) for all semesters.
                $rawResults = Result::where('course', $programme)
                    ->where('session1', $acadSession)
                    ->whereIn('class', $levels)
                    ->whereIn('semester', $semesters)
                    ->get();
                if ($rawResults->isEmpty()) {
                    throw new \RuntimeException('No original student result entries were found.');
                }
                $byStudent = [];
                foreach ($rawResults as $row) {
                    $adm = trim((string) $row->admission_no);
                    $key = (string) $row->class . ':' . ucfirst(strtolower((string) $row->semester));
                    if ($adm === '' || !array_key_exists($key, $curriculum)) {
                        continue;
                    }
                    if (isset($byStudent[$adm][$key])) {
                        throw new \RuntimeException("Duplicate original result for {$adm}, {$key}.");
                    }
                    $byStudent[$adm][$key] = $row;
                }
    
                $currentKey = $finalLevel . ':Second';
                $studentData = [];
                foreach ($byStudent as $adm => $studentRows) {
                    if (!isset($studentRows[$currentKey])) {
                        continue; // Student belongs to another level; not in current computation.
                    }
                    $computed = [];
                    $allPoints = 0.0;
                    $allUnits = 0.0;
                    $yearData = [];
    
                    foreach ($levels as $lvl) {
                        $yearPoints = 0.0;
                        $yearUnits = 0.0;
                        $yearFailed = 0;
                        foreach ($semesters as $sem) {
                            $key = $lvl . ':' . $sem;
                            if (!isset($studentRows[$key])) {
                                throw new \RuntimeException("Missing original result entry for {$adm}, {$lvl} {$sem} semester.");
                            }
                            $row = $studentRows[$key];
                            $official = $curriculum[$key];
                            $found = [];
                            $courses = [];
                            $points = 0.0;
                            $failed = [];
                            $passed = 0;
    
                            // Scan all original result-entry columns, not just slots 1-15.
                            for ($slot = 1; $slot <= 50; $slot++) {
                                $code = $normalize($row->{"ctitle{$slot}"} ?? '');
                                if ($code === '') {
                                    continue;
                                }
                                $rawScore = $row->{"score{$slot}"} ?? null;
                                if (!isset($official[$code])) {
                                    // Removed/obsolete course or old REPEAT placeholder.
                                    // Exclude it entirely, even if a score was entered.
                                    // The historical result entry remains untouched.
                                    // Only courses in the CURRENT curriculum contribute
                                    // to units, grade points, GPA and final CGPA.
                                    continue;
                                }
                                if (isset($found[$code])) {
                                    throw new \RuntimeException("Duplicate curriculum course {$code} for {$adm} ({$lvl} {$sem}).");
                                }
                                $found[$code] = true;
                                if (!is_numeric($rawScore) || (float) $rawScore < 0 || (float) $rawScore > 100) {
                                    throw new \RuntimeException("Invalid/missing score for {$adm}, {$lvl} {$sem}, {$code}.");
                                }
                                $score = (float) $rawScore;
                                $gradePoint = null;
                                $letter = 'F';
                                foreach ($grades as $grade) {
                                    if ($score >= (float) $grade['min'] && $score <= (float) $grade['max']) {
                                        $gradePoint = (float) $grade['point'];
                                        $letter = (string) $grade['letter'];
                                        break;
                                    }
                                }
                                if ($gradePoint === null) {
                                    throw new \RuntimeException("Score {$score} not covered by grading scheme for {$adm}, {$code}.");
                                }
                                $course = $official[$code];
                                // Preserve existing pass threshold (50) and zero grade points
                                // for failed courses; denominator always includes all curriculum units.
                                $earned = $score >= 50 ? $course['unit'] * $gradePoint : 0.0;
                                $points += $earned;
                                if ($score >= 50) {
                                    $passed++;
                                } elseif ($score > 0) {
                                    $failed[] = $course['code'];
                                }
                                $courses[$code] = [
                                    'subject' => $course['subject'],
                                    'code' => $course['code'],
                                    'unit' => $course['unit'],
                                    'score' => $score,
                                    'grade' => $letter,
                                    'point' => $earned,
                                ];
                            }
    
                            // A curriculum course may not exist in an old result-entry
                            // row because the curriculum was amended AFTER that row
                            // was generated. Do not block computation or fabricate a
                            // mark. Include the course's official units in the
                            // denominator and treat its absent score as zero points.
                            $missing = array_diff(array_keys($official), array_keys($found));
                            foreach ($missing as $code) {
                                $course = $official[$code];
                                $courses[$code] = [
                                    'subject' => $course['subject'],
                                    'code' => $course['code'],
                                    'unit' => $course['unit'],
                                    'score' => 0,
                                    'grade' => 'F',
                                    'point' => 0.0,
                                ];
                            }
                            if ($missing) {
                                Log::warning('Curriculum courses absent from original result: counted as zero points', [
                                    'admission_no' => $adm,
                                    'level' => $lvl,
                                    'semester' => $sem,
                                    'courses' => array_values($missing),
                                ]);
                            }
                            // Store current courses in official curriculum order.
                            $ordered = [];
                            foreach (array_keys($official) as $code) {
                                $ordered[] = $courses[$code];
                            }
                            $units = $curriculumUnits[$key];
                            $computed[$key] = [
                                'courses' => $ordered,
                                'units' => $units,
                                'points' => $points,
                                'failed' => $failed,
                                'passed' => $passed,
                                'gpa' => round($points / $units, 2),
                            ];
                            $yearPoints += $points;
                            $yearUnits += $units;
                            $yearFailed += count($failed);
                        }
                        $yearData[$lvl] = [
                            'units' => $yearUnits,
                            'points' => $yearPoints,
                            'failed' => $yearFailed,
                            'cgpa' => round($yearPoints / $yearUnits, 2),
                        ];
                        $allPoints += $yearPoints;
                        $allUnits += $yearUnits;
                    }
    
                    $first = $computed[$finalLevel . ':First'];
                    $second = $computed[$finalLevel . ':Second'];
                    $year = $yearData[$finalLevel];
                    $overallCgpa = $allUnits > 0 ? round($allPoints / $allUnits, 2) : 0;
                    $annualCgpa = $year['cgpa'];
                    $studentData[$adm] = [
                        'source' => $studentRows[$currentKey],
                        'firstGpa' => $first['gpa'],
                        'second' => $second,
                        'year' => $year,
                        'overallUnits' => $allUnits,
                        'overallPoints' => $allPoints,
                        'overallCgpa' => $overallCgpa,
                        'yearData' => $yearData,
                        'yearRemark' => $annualCgpa < 1.5
                            ? 'Advised to withdraw'
                            : ($year['failed'] > 3 ? 'Repeat' : 'No Remark'),
                    ];
                }
    
                if (!$studentData) {
                    throw new \RuntimeException("No {$finalLevel}-level Second semester students could be computed.");
                }
    
                // All students have been validated before any database write.
                DB::transaction(function () use ($studentData, $acadSession, $programme, $level, $semester, $levels) {
                    $serial = 1;
                    foreach ($studentData as $adm => $data) {
                        $source = $data['source'];
                        $second = $data['second'];
                        $year = $data['year'];
                        $record = new ResultCompute();
                        $record->admission_no = $adm;
                        $record->surname = $source->surname ?? '';
                        $record->first_name = $source->first_name ?? '';
                        $record->other_name = $source->other_name ?? '';
                        $record->student_full_name = trim(implode(' ', array_filter([
                            $record->surname, $record->first_name, $record->other_name,
                        ], static fn ($v) => trim((string) $v) !== '')));
                        $record->class = $level;
                        $record->semester = $semester;
                        $record->session1 = $acadSession;
                        $record->course = $programme;
                        $record->picture_dir = $source->picture_dir ?? '';
                        $record->no_of_course = count($second['courses']);
                        $record->total_course_unit = $second['units'];
                        $record->total_grade_point = $second['points'];
                        $record->total_failed_course = count($second['failed']);
                        $record->gpa1 = $data['firstGpa'];
                        $record->gpa = $second['gpa'];
                        $record->gpa2 = $second['gpa'];
                        $record->cgpa = $year['cgpa'];
                        $record->all_total_course_unit = $year['units'];
                        $record->all_total_grade_point = $year['points'];
                        $record->all_total_failed_course = $year['failed'];
                        $record->failed_course = implode(', ', $second['failed']);
                        $record->remark = count($second['failed']) > 0 ? 'HAS CARRYOVER' : 'PASSED ALL';
                        $record->total_remark = $data['yearRemark'];
    
                        // Final CGPA fields are computed directly from original
                        // semester entries + curriculum, not stale computed totals.
                        foreach ($levels as $lvl) {
                            // Store academic-year CGPA in matching level fields:
                            // 100 -> cgpa1, 200 -> cgpa2, 300 -> cgpa3.
                            $field = 'cgpa' . ((int) $lvl / 100);
                            $record->{$field} = $data['yearData'][$lvl]['cgpa'];
                        }
                        $record->total_cgpa = $data['overallCgpa'];
                        $record->total_grade_point_new = $data['overallPoints'];
                        $record->total_course_unit_new = $data['overallUnits'];
    
                        foreach ($second['courses'] as $index => $course) {
                            $slot = $index + 1;
                            $record->{"subject{$slot}"} = $course['subject'];
                            $record->{"ctitle{$slot}"} = $course['code'];
                            $record->{"unit{$slot}"} = $course['unit'];
                            $record->{"score{$slot}"} = $course['score'];
                            $record->{"subjectgrade{$slot}"} = $course['grade'];
                            $record->{"ctotal{$slot}"} = $course['point'];
                        }
                        foreach (array_slice($second['failed'], 0, 15) as $index => $code) {
                            $record->{'carryover' . ($index + 1)} = $code;
                        }
                        $record->sn = $serial++;
                        $record->save();
                    }
    
                    if (auth()->check()) {
                        \App\Models\LogActivity::create([
                            'user_id' => auth()->id(),
                            'ip_address' => request()->ip(),
                            'activity' => "Student results for {$acadSession} {$programme} {$level} {$semester} computed by "
                                . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                            'activity_date' => now(),
                        ]);
                    }
                });
    
                return redirect()->route('result-compute')
                    ->with('success', "{$finalLevel}-level Second semester and final curriculum-based CGPA computed successfully.");
            } catch (\Throwable $e) {
                Log::error('secondSemester300 curriculum computation failed', [
                    'session' => $acadSession,
                    'programme' => $programme,
                    'level' => $level,
                    'semester' => $semester,
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]);
                return redirect()->back()->with('error', $e instanceof \RuntimeException
                    ? $e->getMessage()
                    : 'Unable to compute the result. Check the application log.');
            }
        }


// Standalone method snippet; paste only this method into ResultController. Preserve the original method name secondSemester300Two.

 public function secondSemester300Two($acadSession, $programme, $level, $semester, Request $request)
        {
            try {
                $level = (string) $level;
                $semester = ucfirst(strtolower(trim((string) $semester)));
                if ($semester !== 'Second') {
                    throw new \RuntimeException('This method is for Second semester only.');
                }
    
                $programmeInfo = CourseStudy::where('dept_name', $programme)->first();
                $duration = (int) ($programmeInfo->dept_duration ?? 0);
                if (!in_array($duration, [2, 3], true)) {
                    throw new \RuntimeException('Unsupported or missing programme duration.');
                }
                // Two-year programmes finish at 200; three-year programmes finish at 300.
                // Retain the method name for compatibility with existing routes/callers.
                $finalLevel = $duration === 2 ? '200' : '300';
                if ($level !== $finalLevel) {
                    throw new \RuntimeException(
                        "For a {$duration}-year programme, final computation must use {$finalLevel} level Second semester."
                    );
                }
                $levels = $duration === 3 ? ['100', '200', '300'] : ['100', '200'];
                $semesters = ['First', 'Second'];
    
                if (ResultCompute::where('course', $programme)
                    ->where('session1', $acadSession)
                    ->where('class', $level)
                    ->where('semester', 'Second')
                    ->exists()) {
                    return redirect()->back()->with(
                        'error',
                        "{$finalLevel} level Second semester has already been computed. Preview it or delete it before recomputing."
                    );
                }
    
                $grading = GradingSystem::first();
                if (!$grading) {
                    throw new \RuntimeException('The grading system has not been configured.');
                }
                $grades = [
                    ['min' => $grading->grade01, 'max' => $grading->grade02, 'point' => $grading->unit01, 'letter' => $grading->lgrade1],
                    ['min' => $grading->grade11, 'max' => $grading->grade12, 'point' => $grading->unit02, 'letter' => $grading->lgrade2],
                    ['min' => $grading->grade21, 'max' => $grading->grade22, 'point' => $grading->unit03, 'letter' => $grading->lgrade3],
                    ['min' => $grading->grade31, 'max' => $grading->grade32, 'point' => $grading->unit04, 'letter' => $grading->lgrade4],
                    ['min' => $grading->grade41, 'max' => $grading->grade42, 'point' => $grading->unit05, 'letter' => $grading->lgrade5],
                    ['min' => $grading->grade51, 'max' => $grading->grade52, 'point' => $grading->unit06, 'letter' => $grading->lgrade6],
                ];
    
                // Ignore spaces/case differences in course codes (GHT 204 = GHT204).
                // Only use this normalized value for matching, not for display/storage.
                $normalize = static function ($code) {
                    return strtoupper(preg_replace('/\\s+/', '', trim((string) $code)));
                };
    
                // Fetch official curriculum once for every semester in this programme.
                $curriculum = [];
                $curriculumUnits = [];
                foreach ($levels as $lvl) {
                    foreach ($semesters as $sem) {
                        $key = $lvl . ':' . $sem;
                        $rows = Course::where('course', $programme)
                            ->where('level', $lvl)
                            ->where('semester', $sem)
                            ->get();
                        if ($rows->isEmpty()) {
                            throw new \RuntimeException("Curriculum missing for {$lvl} {$sem} semester.");
                        }
                        $curriculum[$key] = [];
                        $curriculumUnits[$key] = 0.0;
                        foreach ($rows as $course) {
                            $code = $normalize($course->course_code);
                            $unit = (float) $course->course_unit;
                            if ($code === '' || $unit <= 0 || isset($curriculum[$key][$code])) {
                                throw new \RuntimeException("Invalid/duplicate curriculum course in {$lvl} {$sem} semester: {$code}.");
                            }
                            $curriculum[$key][$code] = [
                                'code' => trim((string) $course->course_code),
                                'subject' => (string) $course->course_title,
                                'unit' => $unit,
                            ];
                            $curriculumUnits[$key] += $unit;
                        }
                        if (count($curriculum[$key]) > 19) {
                            throw new \RuntimeException("{$lvl} {$sem} curriculum exceeds the 19 course columns in result_computes.");
                        }
                    }
                }
    
                // Fetch original result entry (not result_computes) for all semesters.
                $rawResults = Result::where('course', $programme)
                    ->where('session1', $acadSession)
                    ->whereIn('class', $levels)
                    ->whereIn('semester', $semesters)
                    ->get();
                if ($rawResults->isEmpty()) {
                    throw new \RuntimeException('No original student result entries were found.');
                }
                $byStudent = [];
                foreach ($rawResults as $row) {
                    $adm = trim((string) $row->admission_no);
                    $key = (string) $row->class . ':' . ucfirst(strtolower((string) $row->semester));
                    if ($adm === '' || !array_key_exists($key, $curriculum)) {
                        continue;
                    }
                    if (isset($byStudent[$adm][$key])) {
                        throw new \RuntimeException("Duplicate original result for {$adm}, {$key}.");
                    }
                    $byStudent[$adm][$key] = $row;
                }
    
                $currentKey = $finalLevel . ':Second';
                $studentData = [];
                foreach ($byStudent as $adm => $studentRows) {
                    if (!isset($studentRows[$currentKey])) {
                        continue; // Student belongs to another level; not in current computation.
                    }
                    $computed = [];
                    $allPoints = 0.0;
                    $allUnits = 0.0;
                    $yearData = [];
    
                    foreach ($levels as $lvl) {
                        $yearPoints = 0.0;
                        $yearUnits = 0.0;
                        $yearFailed = 0;
                        foreach ($semesters as $sem) {
                            $key = $lvl . ':' . $sem;
                            if (!isset($studentRows[$key])) {
                                throw new \RuntimeException("Missing original result entry for {$adm}, {$lvl} {$sem} semester.");
                            }
                            $row = $studentRows[$key];
                            $official = $curriculum[$key];
                            $found = [];
                            $courses = [];
                            $points = 0.0;
                            $failed = [];
                            $passed = 0;
    
                            // Scan all original result-entry columns, not just slots 1-15.
                            for ($slot = 1; $slot <= 50; $slot++) {
                                $code = $normalize($row->{"ctitle{$slot}"} ?? '');
                                if ($code === '') {
                                    continue;
                                }
                                $rawScore = $row->{"score{$slot}"} ?? null;
                                if (!isset($official[$code])) {
                                    // Removed/obsolete course or old REPEAT placeholder.
                                    // Exclude it entirely, even if a score was entered.
                                    // The historical result entry remains untouched.
                                    // Only courses in the CURRENT curriculum contribute
                                    // to units, grade points, GPA and final CGPA.
                                    continue;
                                }
                                if (isset($found[$code])) {
                                    throw new \RuntimeException("Duplicate curriculum course {$code} for {$adm} ({$lvl} {$sem}).");
                                }
                                $found[$code] = true;
                                if (!is_numeric($rawScore) || (float) $rawScore < 0 || (float) $rawScore > 100) {
                                    throw new \RuntimeException("Invalid/missing score for {$adm}, {$lvl} {$sem}, {$code}.");
                                }
                                $score = (float) $rawScore;
                                $gradePoint = null;
                                $letter = 'F';
                                foreach ($grades as $grade) {
                                    if ($score >= (float) $grade['min'] && $score <= (float) $grade['max']) {
                                        $gradePoint = (float) $grade['point'];
                                        $letter = (string) $grade['letter'];
                                        break;
                                    }
                                }
                                if ($gradePoint === null) {
                                    throw new \RuntimeException("Score {$score} not covered by grading scheme for {$adm}, {$code}.");
                                }
                                $course = $official[$code];
                                // Preserve existing pass threshold (50) and zero grade points
                                // for failed courses; denominator always includes all curriculum units.
                                $earned = $score >= 50 ? $course['unit'] * $gradePoint : 0.0;
                                $points += $earned;
                                if ($score >= 50) {
                                    $passed++;
                                } elseif ($score > 0) {
                                    $failed[] = $course['code'];
                                }
                                $courses[$code] = [
                                    'subject' => $course['subject'],
                                    'code' => $course['code'],
                                    'unit' => $course['unit'],
                                    'score' => $score,
                                    'grade' => $letter,
                                    'point' => $earned,
                                ];
                            }
    
                            // A curriculum course may not exist in an old result-entry
                            // row because the curriculum was amended AFTER that row
                            // was generated. Do not block computation or fabricate a
                            // mark. Include the course's official units in the
                            // denominator and treat its absent score as zero points.
                            $missing = array_diff(array_keys($official), array_keys($found));
                            foreach ($missing as $code) {
                                $course = $official[$code];
                                $courses[$code] = [
                                    'subject' => $course['subject'],
                                    'code' => $course['code'],
                                    'unit' => $course['unit'],
                                    'score' => 0,
                                    'grade' => 'F',
                                    'point' => 0.0,
                                ];
                            }
                            if ($missing) {
                                Log::warning('Curriculum courses absent from original result: counted as zero points', [
                                    'admission_no' => $adm,
                                    'level' => $lvl,
                                    'semester' => $sem,
                                    'courses' => array_values($missing),
                                ]);
                            }
                            // Store current courses in official curriculum order.
                            $ordered = [];
                            foreach (array_keys($official) as $code) {
                                $ordered[] = $courses[$code];
                            }
                            $units = $curriculumUnits[$key];
                            $computed[$key] = [
                                'courses' => $ordered,
                                'units' => $units,
                                'points' => $points,
                                'failed' => $failed,
                                'passed' => $passed,
                                'gpa' => round($points / $units, 2),
                            ];
                            $yearPoints += $points;
                            $yearUnits += $units;
                            $yearFailed += count($failed);
                        }
                        $yearData[$lvl] = [
                            'units' => $yearUnits,
                            'points' => $yearPoints,
                            'failed' => $yearFailed,
                            'cgpa' => round($yearPoints / $yearUnits, 2),
                        ];
                        $allPoints += $yearPoints;
                        $allUnits += $yearUnits;
                    }
    
                    $first = $computed[$finalLevel . ':First'];
                    $second = $computed[$finalLevel . ':Second'];
                    $year = $yearData[$finalLevel];
                    $overallCgpa = $allUnits > 0 ? round($allPoints / $allUnits, 2) : 0;
                    $annualCgpa = $year['cgpa'];
                    $studentData[$adm] = [
                        'source' => $studentRows[$currentKey],
                        'firstGpa' => $first['gpa'],
                        'second' => $second,
                        'year' => $year,
                        'overallUnits' => $allUnits,
                        'overallPoints' => $allPoints,
                        'overallCgpa' => $overallCgpa,
                        'yearData' => $yearData,
                        'yearRemark' => $annualCgpa < 1.5
                            ? 'Advised to withdraw'
                            : ($year['failed'] > 3 ? 'Repeat' : 'No Remark'),
                    ];
                }
    
                if (!$studentData) {
                    throw new \RuntimeException("No {$finalLevel}-level Second semester students could be computed.");
                }
    
                // All students have been validated before any database write.
                DB::transaction(function () use ($studentData, $acadSession, $programme, $level, $semester, $levels) {
                    $serial = 1;
                    foreach ($studentData as $adm => $data) {
                        $source = $data['source'];
                        $second = $data['second'];
                        $year = $data['year'];
                        $record = new ResultCompute();
                        $record->admission_no = $adm;
                        $record->surname = $source->surname ?? '';
                        $record->first_name = $source->first_name ?? '';
                        $record->other_name = $source->other_name ?? '';
                        $record->student_full_name = trim(implode(' ', array_filter([
                            $record->surname, $record->first_name, $record->other_name,
                        ], static fn ($v) => trim((string) $v) !== '')));
                        $record->class = $level;
                        $record->semester = $semester;
                        $record->session1 = $acadSession;
                        $record->course = $programme;
                        $record->picture_dir = $source->picture_dir ?? '';
                        $record->no_of_course = count($second['courses']);
                        $record->total_course_unit = $second['units'];
                        $record->total_grade_point = $second['points'];
                        $record->total_failed_course = count($second['failed']);
                        $record->gpa1 = $data['firstGpa'];
                        $record->gpa = $second['gpa'];
                        $record->gpa2 = $second['gpa'];
                        $record->cgpa = $year['cgpa'];
                        $record->all_total_course_unit = $year['units'];
                        $record->all_total_grade_point = $year['points'];
                        $record->all_total_failed_course = $year['failed'];
                        $record->failed_course = implode(', ', $second['failed']);
                        $record->remark = count($second['failed']) > 0 ? 'HAS CARRYOVER' : 'PASSED ALL';
                        $record->total_remark = $data['yearRemark'];
    
                        // Final CGPA fields are computed directly from original
                        // semester entries + curriculum, not stale computed totals.
                        foreach ($levels as $lvl) {
                            // Store academic-year CGPA in matching level fields:
                            // 100 -> cgpa1, 200 -> cgpa2, 300 -> cgpa3.
                            $field = 'cgpa' . ((int) $lvl / 100);
                            $record->{$field} = $data['yearData'][$lvl]['cgpa'];
                        }
                        $record->total_cgpa = $data['overallCgpa'];
                        $record->total_grade_point_new = $data['overallPoints'];
                        $record->total_course_unit_new = $data['overallUnits'];
    
                        foreach ($second['courses'] as $index => $course) {
                            $slot = $index + 1;
                            $record->{"subject{$slot}"} = $course['subject'];
                            $record->{"ctitle{$slot}"} = $course['code'];
                            $record->{"unit{$slot}"} = $course['unit'];
                            $record->{"score{$slot}"} = $course['score'];
                            $record->{"subjectgrade{$slot}"} = $course['grade'];
                            $record->{"ctotal{$slot}"} = $course['point'];
                        }
                        foreach (array_slice($second['failed'], 0, 15) as $index => $code) {
                            $record->{'carryover' . ($index + 1)} = $code;
                        }
                        $record->sn = $serial++;
                        $record->save();
                    }
    
                    if (auth()->check()) {
                        \App\Models\LogActivity::create([
                            'user_id' => auth()->id(),
                            'ip_address' => request()->ip(),
                            'activity' => "Student results for {$acadSession} {$programme} {$level} {$semester} computed by "
                                . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                            'activity_date' => now(),
                        ]);
                    }
                });
    
                return redirect()->route('result-compute')
                    ->with('success', "{$finalLevel}-level Second semester and final curriculum-based CGPA computed successfully.");
            } catch (\Throwable $e) {
                Log::error('secondSemester300Two curriculum computation failed', [
                    'session' => $acadSession,
                    'programme' => $programme,
                    'level' => $level,
                    'semester' => $semester,
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ]);
                return redirect()->back()->with('error', $e instanceof \RuntimeException
                    ? $e->getMessage()
                    : 'Unable to compute the result. Check the application log.');
            }
        }

    
    public function calculateFinalCgpa($acadSession, $programme, $level, $semester, $courseDuration)
    {
        // Step 1: Get all the results for the students based on the session, level, and course
        $results = Result::where('semester', $semester)
                        ->where('class', $level)
                        ->where('session1', $acadSession)
                        ->where('course', $programme)
                        ->get();

        $totalStudent = $results->count();  // Get the total number of students

        // Step 2: Loop through each student result
        foreach ($results as $result) {
            // Step 3: Get the relevant CGPA and grade points based on duration and level
            if ($courseDuration == 2 and $level == 200) {
                // Fetch CGPA and grade points for 100 level and 200 level second semesters
                $firstLevelData = ResultCompute::where('class', 100)
                                            ->where('semester', 'second')
                                            ->where('session1', $acadSession)
                                            ->where('course', $programme)
                                            ->where('admission_no', $result->admission_no) 
                                            ->first();

                $secondLevelData = ResultCompute::where('class', 200)
                                                ->where('semester', 'second')
                                                ->where('session1', $acadSession)
                                                ->where('course', $programme)
                                                ->where('admission_no', $result->admission_no) 
                                                ->first();

                // Fetch CGPA for the first and second levels
                $cgpa100 = $firstLevelData ? $firstLevelData->cgpa : 0;
                $cgpa200 = $secondLevelData ? $secondLevelData->cgpa : 0;

                // Calculate total grade points and total course units for 100 and 200 level second semesters
                $totalGradePoints100 = $firstLevelData ? $firstLevelData->all_total_grade_point : 0;
                $totalCourseUnits100 = $firstLevelData ? $firstLevelData->all_total_course_unit : 0;

                $totalGradePoints200 = $secondLevelData ? $secondLevelData->all_total_grade_point : 0;
                $totalCourseUnits200 = $secondLevelData ? $secondLevelData->all_total_course_unit : 0;

                // Calculate the total CGPA (sum of grade points / sum of course units)
                $totalGradePoints = $totalGradePoints100 + $totalGradePoints200;
                $totalCourseUnits = $totalCourseUnits100 + $totalCourseUnits200;

                $totalCgpa = ($totalCourseUnits > 0) ? $totalGradePoints / $totalCourseUnits : 0;

                // Save the CGPAs for the 200 level second semester
                if ($secondLevelData) {
                    $secondLevelData->cgpa1 = $cgpa100;
                    $secondLevelData->cgpa2 = $cgpa200;
                    $secondLevelData->total_cgpa = $totalCgpa;
                    $secondLevelData->total_grade_point_new = $totalGradePoints;
                    $secondLevelData->total_course_unit_new = $totalCourseUnits;
                    $secondLevelData->save();
                }                
        
            } elseif ($courseDuration == 2 and $level == 'NDII') {
                // Fetch CGPA and grade points for NDI level and NDII level second semesters
                $firstLevelData = ResultCompute::where('class', 'NDI')
                                            ->where('semester', 'second')
                                            ->where('session1', $acadSession)
                                            ->where('course', $programme)
                                            ->where('admission_no', $result->admission_no) 
                                            ->first();

                $secondLevelData = ResultCompute::where('class', 'NDII')
                                                ->where('semester', 'second')
                                                ->where('session1', $acadSession)
                                                ->where('course', $programme)
                                                ->where('admission_no', $result->admission_no) 
                                                ->first();

                // Fetch CGPA for the first and second levels
                $cgpa100 = $firstLevelData ? $firstLevelData->cgpa : 0;
                $cgpa200 = $secondLevelData ? $secondLevelData->cgpa : 0;

                // Calculate total grade points and total course units for NDI and NDII level second semesters
                $totalGradePoints100 = $firstLevelData ? $firstLevelData->all_total_grade_point : 0;
                $totalCourseUnits100 = $firstLevelData ? $firstLevelData->all_total_course_unit : 0;

                $totalGradePoints200 = $secondLevelData ? $secondLevelData->all_total_grade_point : 0;
                $totalCourseUnits200 = $secondLevelData ? $secondLevelData->all_total_course_unit : 0;

                // Calculate the total CGPA (sum of grade points / sum of course units)
                $totalGradePoints = $totalGradePoints100 + $totalGradePoints200;
                $totalCourseUnits = $totalCourseUnits100 + $totalCourseUnits200;

                $totalCgpa = ($totalCourseUnits > 0) ? $totalGradePoints / $totalCourseUnits : 0;

                // Save the CGPAs for the NDII level second semester
                if ($secondLevelData) {
                    $secondLevelData->cgpa1 = $cgpa100;
                    $secondLevelData->cgpa2 = $cgpa200;
                    $secondLevelData->total_cgpa = $totalCgpa;
                    $secondLevelData->total_grade_point_new = $totalGradePoints;
                    $secondLevelData->total_course_unit_new = $totalCourseUnits;
                    $secondLevelData->save();
                }                
        
            } elseif ($courseDuration == 2 and $level == 'HNDII') {
                // Fetch CGPA and grade points for HNDI level and HNDII level second semesters
                $firstLevelData = ResultCompute::where('class', 'HNDI')
                                            ->where('semester', 'second')
                                            ->where('session1', $acadSession)
                                            ->where('course', $programme)
                                            ->where('admission_no', $result->admission_no) 
                                            ->first();

                $secondLevelData = ResultCompute::where('class', 'HNDII')
                                                ->where('semester', 'second')
                                                ->where('session1', $acadSession)
                                                ->where('course', $programme)
                                                ->where('admission_no', $result->admission_no) 
                                                ->first();

                // Fetch CGPA for the first and second levels
                $cgpa100 = $firstLevelData ? $firstLevelData->cgpa : 0;
                $cgpa200 = $secondLevelData ? $secondLevelData->cgpa : 0;

                // Calculate total grade points and total course units for HNDI and HNDII level second semesters
                $totalGradePoints100 = $firstLevelData ? $firstLevelData->all_total_grade_point : 0;
                $totalCourseUnits100 = $firstLevelData ? $firstLevelData->all_total_course_unit : 0;

                $totalGradePoints200 = $secondLevelData ? $secondLevelData->all_total_grade_point : 0;
                $totalCourseUnits200 = $secondLevelData ? $secondLevelData->all_total_course_unit : 0;

                // Calculate the total CGPA (sum of grade points / sum of course units)
                $totalGradePoints = $totalGradePoints100 + $totalGradePoints200;
                $totalCourseUnits = $totalCourseUnits100 + $totalCourseUnits200;

                $totalCgpa = ($totalCourseUnits > 0) ? $totalGradePoints / $totalCourseUnits : 0;

                // Save the CGPAs for the HNDII level second semester
                if ($secondLevelData) {
                    $secondLevelData->cgpa1 = $cgpa100;
                    $secondLevelData->cgpa2 = $cgpa200;
                    $secondLevelData->total_cgpa = $totalCgpa;
                    $secondLevelData->total_grade_point_new = $totalGradePoints;
                    $secondLevelData->total_course_unit_new = $totalCourseUnits;
                    $secondLevelData->save();
                }                
        
            } elseif ($courseDuration == 3 and $level == 300) {
                // Fetch CGPA and grade points for 100, 200, and 300 level second semesters
                $firstLevelData = ResultCompute::where('class', 100)
                                            ->where('semester', 'second')
                                            ->where('session1', $acadSession)
                                            ->where('course', $programme)
                                            ->where('admission_no', $result->admission_no) 
                                            ->first();

                $secondLevelData = ResultCompute::where('class', 200)
                                                ->where('semester', 'second')
                                                ->where('session1', $acadSession)
                                                ->where('course', $programme)
                                                ->where('admission_no', $result->admission_no) 
                                                ->first();

                $thirdLevelData = ResultCompute::where('class', 300)
                                            ->where('semester', 'second')
                                            ->where('session1', $acadSession)
                                            ->where('course', $programme)
                                            ->where('admission_no', $result->admission_no) // Assuming student_id exists
                                            ->first();

                // Fetch CGPAs for all 3 levels
                $cgpa100 = $firstLevelData ? $firstLevelData->cgpa : 0;
                $cgpa200 = $secondLevelData ? $secondLevelData->cgpa : 0;
                $cgpa300 = $thirdLevelData ? $thirdLevelData->cgpa : 0;

                // Calculate total grade points and total course units for 100, 200, and 300 level second semesters
                $totalGradePoints100 = $firstLevelData ? $firstLevelData->all_total_grade_point : 0;
                $totalCourseUnits100 = $firstLevelData ? $firstLevelData->all_total_course_unit : 0;

                $totalGradePoints200 = $secondLevelData ? $secondLevelData->all_total_grade_point : 0;
                $totalCourseUnits200 = $secondLevelData ? $secondLevelData->all_total_course_unit : 0;

                $totalGradePoints300 = $thirdLevelData ? $thirdLevelData->all_total_grade_point : 0;
                $totalCourseUnits300 = $thirdLevelData ? $thirdLevelData->all_total_course_unit : 0;

                // Calculate the total CGPA (sum of grade points / sum of course units)
                $totalGradePoints = $totalGradePoints100 + $totalGradePoints200 + $totalGradePoints300;
                $totalCourseUnits = $totalCourseUnits100 + $totalCourseUnits200 + $totalCourseUnits300;

                $totalCgpa = ($totalCourseUnits > 0) ? $totalGradePoints / $totalCourseUnits : 0;

                // Save the CGPAs for the 300 level second semester
                if ($thirdLevelData) {
                    $thirdLevelData->cgpa1 = $cgpa100;
                    $thirdLevelData->cgpa2 = $cgpa200;
                    $thirdLevelData->cgpa3 = $cgpa300;
                    $thirdLevelData->total_cgpa = $totalCgpa;
                    $thirdLevelData->total_grade_point_new = $totalGradePoints;
                    $thirdLevelData->total_course_unit_new = $totalCourseUnits;
                    $thirdLevelData->save();
                }
            }elseif ($courseDuration == 2 and $level == 300) {
                // Fetch CGPA and grade points for 200, and 300 level second semesters
                // $firstLevelData = ResultCompute::where('class', 100)
                //                             ->where('semester', 'second')
                //                             ->where('session1', $acadSession)
                //                             ->where('course', $programme)
                //                             ->where('admission_no', $result->admission_no) 
                //                             ->first();

                $secondLevelData = ResultCompute::where('class', 200)
                                                ->where('semester', 'second')
                                                ->where('session1', $acadSession)
                                                ->where('course', $programme)
                                                ->where('admission_no', $result->admission_no) 
                                                ->first();

                $thirdLevelData = ResultCompute::where('class', 300)
                                            ->where('semester', 'second')
                                            ->where('session1', $acadSession)
                                            ->where('course', $programme)
                                            ->where('admission_no', $result->admission_no) // Assuming student_id exists
                                            ->first();

                // Fetch CGPAs for all 3 levels
                // $cgpa100 = $firstLevelData ? $firstLevelData->cgpa : 0;
                $cgpa200 = $secondLevelData ? $secondLevelData->cgpa : 0;
                $cgpa300 = $thirdLevelData ? $thirdLevelData->cgpa : 0;

                // Calculate total grade points and total course units for 200, and 300 level second semesters
                // $totalGradePoints100 = $firstLevelData ? $firstLevelData->all_total_grade_point : 0;
                // $totalCourseUnits100 = $firstLevelData ? $firstLevelData->all_total_course_unit : 0;

                $totalGradePoints200 = $secondLevelData ? $secondLevelData->all_total_grade_point : 0;
                $totalCourseUnits200 = $secondLevelData ? $secondLevelData->all_total_course_unit : 0;

                $totalGradePoints300 = $thirdLevelData ? $thirdLevelData->all_total_grade_point : 0;
                $totalCourseUnits300 = $thirdLevelData ? $thirdLevelData->all_total_course_unit : 0;

                // Calculate the total CGPA (sum of grade points / sum of course units)
                $totalGradePoints = $totalGradePoints200 + $totalGradePoints300;
                $totalCourseUnits = $totalCourseUnits200 + $totalCourseUnits300;

                $totalCgpa = ($totalCourseUnits > 0) ? $totalGradePoints / $totalCourseUnits : 0;

                // Save the CGPAs for the 300 level second semester
                if ($thirdLevelData) {
                    $thirdLevelData->cgpa2 = $cgpa200;
                    $thirdLevelData->cgpa3 = $cgpa300;
                    $thirdLevelData->total_cgpa = $totalCgpa;
                    $thirdLevelData->total_grade_point_new = $totalGradePoints;
                    $thirdLevelData->total_course_unit_new = $totalCourseUnits;
                    $thirdLevelData->save();
                }
            }
            
        }
        
    }


    public function resultDelete(Request $request)
    {
        $request->validate([
            'programme'     => 'required|string',
            'acad_session'  => 'required|integer',
            'stdLevel'      => 'required|string',
            'semester'      => 'required|string',
        ]);

        $acadSession = $request->acad_session;
        $programme = $request->programme;
        $level = $request->stdLevel;
        $semester = $request->semester;

        $deleted = ResultCompute::where('course', $request->programme)
                    ->where('session1', $request->acad_session)
                    ->where('class', $request->stdLevel)
                    ->where('semester', $request->semester)
                    ->delete();

        if ($deleted) {
            //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => "Student results for {$acadSession} {$programme} {$level} {$semester} deleted by " . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }
            return response()->json(['status' => 'success', 'message' => 'Results deleted successfully.']);
        } else {
            return response()->json(['status' => 'error', 'message' => 'No matching results found.'], 404);
        }
    }

    public function preview(Request $request)
    { 
        // Validate the incoming request data
        $validatedData = $request->validate([
            'stdLevel'     => 'required|string',
            'semester'     => 'required|string',
            'acad_session' => 'required|string',
            'programme'    => 'required|string',
        ]);

        // Retrieve validated input
        $level       = $validatedData['stdLevel'];
        $semester    = ucfirst(strtolower($validatedData['semester'])); 
        $acadSession = $validatedData['acad_session'];
        $programme   = $validatedData['programme'];

        $courseStudy = CourseStudy::where('dept_name', $validatedData['programme'])->first();
        $courseDuration = $courseStudy->dept_duration;
        
         if($courseDuration == 2 && $programme == 'Diploma in Community Health(CHEW)(DE)'){
            // Define the mapping of level and semester combinations to methods
            $methodMap = [
                '200'  => ['First' => 'preview100First',  'Second' => 'preview100Second'],
                '300'  => ['First' => 'preview100First',  'Second' => 'preview300Second'],               
                
            ];
        }
        
         elseif($courseDuration == 2 && $programme == 'Diploma for Health Technicians'){
            // Define the mapping of level and semester combinations to methods
            $methodMap = [
                '200'  => ['First' => 'preview100First',  'Second' => 'preview100Second'],
                '300'  => ['First' => 'preview100First',  'Second' => 'preview300Second'],               
                
            ];
        }

        elseif($courseDuration == 2){
            // Define the mapping of level and semester combinations to methods
            $methodMap = [
                '100'  => ['First' => 'preview100First',  'Second' => 'preview100Second'],
                '200'  => ['First' => 'preview100First',  'Second' => 'preview300Second'],                
                'NDI'  => ['First' => 'preview100First',  'Second' => 'preview100Second'],
                'NDII' => ['First' => 'preview100First',  'Second' => 'preview300Second'],
				'HNDI'  => ['First' => 'preview100First',  'Second' => 'preview100Second'],
                'HNDII' => ['First' => 'preview100First',  'Second' => 'preview300Second'],
            ];
        }
        elseif($courseDuration == 3){
                // Define the mapping of level and semester combinations to methods
                $methodMap = [
                    '100'  => ['First' => 'preview100First',  'Second' => 'preview100Second'],
                    '200'  => ['First' => 'preview100First',  'Second' => 'preview100Second'],
                    '300'  => ['First' => 'preview100First',  'Second' => 'preview300Second'],                    
                ];
        }

        // Check if the provided level and semester have a corresponding method
        if (isset($methodMap[$level][$semester])) {
            $method = $methodMap[$level][$semester];
            return $this->$method($acadSession, $programme, $level, $semester, $request);
        }        

        // Handle other cases or return a default response
        return redirect()->back()->with('error', 'Invalid selection made.');     

        
    }

    public function preview100First($acadSession, $programme, $level, $semester,Request $request)
    {

        try {
            // Query the results based on the validated data
            $results = ResultCompute::where('course', $programme)
                ->where('session1', $acadSession)
                ->where('class', $level)
                ->where('semester', $semester)
                ->paginate(1);

            // Check if the results are empty
            if ($results->isEmpty()) {
                \Log::info('No results found for the given parameters.');
                return redirect()->route('result-compute-preview')->with('error', 'No results found.');
            }

            // Map the data into a format for the view
            $studentData = $results->map(function ($item) {
                return [
                    'stusurname' => $item->student_full_name ?? 'No Name',
                    'stuno' => $item->admission_no ?? 'No Matric No',
                    'class' => $item->class ?? 'No Level',
                    'coursekeep' => $item->course ?? 'No Programme',
                    'studpicture' => $item->picture_dir ?? 'No Picture',
                    'totalGradePoints' => $item->total_grade_point ?? 0,
                    'totalUnits' => $item->total_course_unit ?? 0,
                    'totalGPA' => $item->gpa ?? 0.0,
                    'letterGrade' => $item->subjectgrade1 ?? 'No Grade',
                    'remarks' => $item->remark ?? 'No Remarks',
                    'failedRemarks' => $item->failed_course ?? 'No failed course',
                    // Safely map course titles, grades, units, and scores
                    'ctitles' => array_map(fn($i) => $item->{"ctitle{$i}"} ?? null, range(1, 17)),
                    'subjects' => array_map(fn($i) => $item->{"subject{$i}"} ?? null, range(1, 16)),
                    'subjectGrades' => array_map(fn($i) => $item->{"subjectgrade{$i}"} ?? null, range(1, 17)),
                    'units' => array_map(fn($i) => $item->{"unit{$i}"} ?? null, range(1, 18)),
                    'scores' => array_map(fn($i) => $item->{"score{$i}"} ?? null, range(1, 19)),
                ];
            });

            $hod = hod::where('course', $programme)->first();
            $grading = GradingSystem::first();
            $grades = [
                ['min' => $grading->grade01, 'max' => $grading->grade02, 'unit' => $grading->unit01, 'letter_grade' => $grading->lgrade1],
                ['min' => $grading->grade11, 'max' => $grading->grade12, 'unit' => $grading->unit02, 'letter_grade' => $grading->lgrade2],
                ['min' => $grading->grade21, 'max' => $grading->grade22, 'unit' => $grading->unit03, 'letter_grade' => $grading->lgrade3],
                ['min' => $grading->grade31, 'max' => $grading->grade32, 'unit' => $grading->unit04, 'letter_grade' => $grading->lgrade4],
                ['min' => $grading->grade41, 'max' => $grading->grade42, 'unit' => $grading->unit05, 'letter_grade' => $grading->lgrade5],
                ['min' => $grading->grade51, 'max' => $grading->grade52, 'unit' => $grading->unit06, 'letter_grade' => $grading->lgrade6],
            ];

            //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => "Student results for {$acadSession} {$programme} {$level} {$semester} viewed by " . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }

            // Render the view with the fetched data
            return view('results.student_result_page', [
                'results' => $results,
                'studentData' => $studentData,
                'semester' => $semester,
                'grades' => $grades,
                'hod' => $hod,
            ]);
        } catch (\Exception $e) {
            // Log the exception for debugging
            \Log::error('Error details: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());

            // Redirect with error message
            return view('results.student_result_page')->with('error', 'An error occurred. Please try again later.');
        }
    }

    public function preview100Second($acadSession, $programme, $level, $semester,Request $request)
    {

        try {
            // Query the results based on the validated data
            $results = ResultCompute::where('course', $programme)
                ->where('session1', $acadSession)
                ->where('class', $level)
                ->where('semester', $semester)
                ->paginate(1);

            // Check if the results are empty
            if ($results->isEmpty()) {
                // \Log::info('No results found for the given parameters.');
                return redirect()->route('result-compute-preview')->with('message', 'No results found.');
            }

            // Map the data into a format for the view
            $studentData = $results->map(function ($item) {
                return [
                    'stusurname' => $item->student_full_name ?? 'No Name',
                    'stuno' => $item->admission_no ?? 'No Matric No',
                    'class' => $item->class ?? 'No Level',
                    'coursekeep' => $item->course ?? 'No Programme',
                    'studpicture' => $item->picture_dir ?? 'No Picture',
                    'totalGradePoints' => $item->total_grade_point ?? 0,
                    'totalUnits' => $item->total_course_unit ?? 0,
                    'totalGPA' => $item->gpa1 ?? 0.0,
                    'totalGPA2' => $item->gpa2 ?? 0.0,
                    'totalCGPA' => $item->cgpa ?? 0.0,
                    'letterGrade' => $item->subjectgrade1 ?? 'No Grade',
                    'remarks' => $item->remark ?? 'No Remarks',
                    'failedRemarks' => $item->failed_course ?? 'No failed course',
                    // Safely map course titles, grades, units, and scores
                    'ctitles' => array_map(fn($i) => $item->{"ctitle{$i}"} ?? null, range(1, 17)),
                    'subjects' => array_map(fn($i) => $item->{"subject{$i}"} ?? null, range(1, 16)),
                    'subjectGrades' => array_map(fn($i) => $item->{"subjectgrade{$i}"} ?? null, range(1, 17)),
                    'units' => array_map(fn($i) => $item->{"unit{$i}"} ?? null, range(1, 18)),
                    'scores' => array_map(fn($i) => $item->{"score{$i}"} ?? null, range(1, 19)),
                ];
            });

            $hod = hod::where('course', $programme)->first();
            $grading = GradingSystem::first();
            $grades = [
                ['min' => $grading->grade01, 'max' => $grading->grade02, 'unit' => $grading->unit01, 'letter_grade' => $grading->lgrade1],
                ['min' => $grading->grade11, 'max' => $grading->grade12, 'unit' => $grading->unit02, 'letter_grade' => $grading->lgrade2],
                ['min' => $grading->grade21, 'max' => $grading->grade22, 'unit' => $grading->unit03, 'letter_grade' => $grading->lgrade3],
                ['min' => $grading->grade31, 'max' => $grading->grade32, 'unit' => $grading->unit04, 'letter_grade' => $grading->lgrade4],
                ['min' => $grading->grade41, 'max' => $grading->grade42, 'unit' => $grading->unit05, 'letter_grade' => $grading->lgrade5],
                ['min' => $grading->grade51, 'max' => $grading->grade52, 'unit' => $grading->unit06, 'letter_grade' => $grading->lgrade6],
            ];

            //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => "Student results for {$acadSession} {$programme} {$level} {$semester} viewed by " . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }

            // Render the view with the fetched data
            return view('results.student_result_page1', [
                'results' => $results,
                'studentData' => $studentData,
                'semester' => $semester,
                'grades' => $grades,
                'hod' => $hod,
            ]);
        } catch (\Exception $e) {
            // Log the exception for debugging
            \Log::error('Error details: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());

            // Redirect with error message
            return view('results.student_result_page1')->with('error', 'An error occurred. Please try again later.');
        }
    }

    public function preview300Second($acadSession, $programme, $level, $semester,Request $request)
    {

        try {
            // Query the results based on the validated data
            $results = ResultCompute::where('course', $programme)
                ->where('session1', $acadSession)
                ->where('class', $level)
                ->where('semester', $semester)
                ->paginate(1);

            // Check if the results are empty
            if ($results->isEmpty()) {
                // \Log::info('No results found for the given parameters.');
                return redirect()->route('result-compute-preview')->with('message', 'No results found.');
            }

            // Map the data into a format for the view
            $studentData = $results->map(function ($item) {
                return [
                    'stusurname' => $item->student_full_name ?? 'No Name',
                    'stuno' => $item->admission_no ?? 'No Matric No',
                    'class' => $item->class ?? 'No Level',
                    'coursekeep' => $item->course ?? 'No Programme',
                    'studpicture' => $item->picture_dir ?? 'No Picture',
                    'totalGradePoints' => $item->total_grade_point ?? 0,
                    'totalUnits' => $item->total_course_unit ?? 0,
                    'totalGPA' => $item->gpa1 ?? 0.0,
                    'totalGPA2' => $item->gpa2 ?? 0.0,
                    'totalCGPA' => $item->cgpa ?? 0.0,
                    'letterGrade' => $item->subjectgrade1 ?? 'No Grade',
                    'remarks' => $item->remark ?? 'No Remarks',
                    'failedRemarks' => $item->failed_course ?? 'No failed course',
                    'cgpa1' => $item->cgpa1 ?? 0.0,
                    'cgpa2' => $item->cgpa2 ?? 0.0,
                    'cgpa3' => $item->cgpa3 ?? 0.0,
                    'totalCGPANEW' => $item->total_cgpa ?? 0.0,
                    'total_grade_point_new' => $item->total_grade_point_new,
                    'total_course_unit_new' => $item->total_course_unit_new,
                    // Safely map course titles, grades, units, and scores
                    'ctitles' => array_map(fn($i) => $item->{"ctitle{$i}"} ?? null, range(1, 17)),
                    'subjects' => array_map(fn($i) => $item->{"subject{$i}"} ?? null, range(1, 16)),
                    'subjectGrades' => array_map(fn($i) => $item->{"subjectgrade{$i}"} ?? null, range(1, 17)),
                    'units' => array_map(fn($i) => $item->{"unit{$i}"} ?? null, range(1, 18)),
                    'scores' => array_map(fn($i) => $item->{"score{$i}"} ?? null, range(1, 19)),
                ];
            });

            $hod = hod::where('course', $programme)->first();
            $grading = GradingSystem::first();
            $grades = [
                ['min' => $grading->grade01, 'max' => $grading->grade02, 'unit' => $grading->unit01, 'letter_grade' => $grading->lgrade1],
                ['min' => $grading->grade11, 'max' => $grading->grade12, 'unit' => $grading->unit02, 'letter_grade' => $grading->lgrade2],
                ['min' => $grading->grade21, 'max' => $grading->grade22, 'unit' => $grading->unit03, 'letter_grade' => $grading->lgrade3],
                ['min' => $grading->grade31, 'max' => $grading->grade32, 'unit' => $grading->unit04, 'letter_grade' => $grading->lgrade4],
                ['min' => $grading->grade41, 'max' => $grading->grade42, 'unit' => $grading->unit05, 'letter_grade' => $grading->lgrade5],
                ['min' => $grading->grade51, 'max' => $grading->grade52, 'unit' => $grading->unit06, 'letter_grade' => $grading->lgrade6],
            ];

            //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => "Student results for {$acadSession} {$programme} {$level} {$semester} viewed by " . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }

            // Render the view with the fetched data
            return view('results.student_result_page2', [
                'results' => $results,
                'studentData' => $studentData,
                'semester' => $semester,
                'grades' => $grades,
                'hod' => $hod,
            ]);
        } catch (\Exception $e) {
            // Log the exception for debugging
            \Log::error('Error details: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());

            // Redirect with error message
            return view('results.student_result_page1')->with('error', 'An error occurred. Please try again later.');
        }
    }

    public function semesterResult()
    {
        $user = auth()->user();
        $rolePermission = $user->semester_result;

        if($rolePermission != 1) {
            return redirect()->back()->with('error', 'You do not have permission to this module.');
        }
        
        if ($user->user_type_status == 1 || $user->department == "ICT") {
            // Superadmin or ICT department → see all programmes
            $programmes = CourseStudyAll::orderBy('department', 'asc')->get();
        } else {
            // Other users → only see their department’s programmes
            $programmes = CourseStudyAll::where('dept', $user->department)
                ->orderBy('department', 'asc')
                ->get();
        }
        $allLevel = StudentLevel::all();

        return view('layout.semester-result', compact('programmes','allLevel'));
    }

    public function semesterResultAction(Request $request)
    {
        $validated = $request->validate([
            'programme' => 'required|string',
            'acad_session' => 'required|string',
            'stdLevel' => 'required|string',
            'semester' => 'required|string',
        ]);
    
        $results = ResultCompute::where('course', $validated['programme'])
            ->where('session1', $validated['acad_session'])
            ->where('semester', $validated['semester'])
            ->where('class', $validated['stdLevel'])
            ->orderby('admission_no', 'asc')
            ->get(); 

        $programme = $validated['programme'];
        $acadsession = $validated['acad_session'];
        $stdLevel = $validated['stdLevel'];
        $semester = $validated['semester'];
        
        //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => "Semester results for {$acadsession} {$programme} {$stdLevel} {$semester} viewed by " . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }
        
        return view('layout.semester-result-view', compact('results','programme','semester','acadsession','stdLevel'));
    }

    public function semesterSummary()
    {
        $user = auth()->user();
        $rolePermission = $user->semester_summary;

        if($rolePermission != 1) {
            return redirect()->back()->with('error', 'You do not have permission to this module.');
        }
        
        if ($user->user_type_status == 1 || $user->department == "ICT") {
            // Superadmin or ICT department → see all programmes
            $programmes = CourseStudyAll::orderBy('department', 'asc')->get();
        } else {
            // Other users → only see their department’s programmes
            $programmes = CourseStudyAll::where('dept', $user->department)
                ->orderBy('department', 'asc')
                ->get();
        }
        $allLevel = StudentLevel::all();

        return view('layout.semester-result-summary', compact('programmes','allLevel'));
    }

    public function semesterSummaryAction(Request $request)
    {
        $validated = $request->validate([
            'programme' => 'required|string',
            'acad_session' => 'required|string',
            'stdLevel' => 'required|string',            
        ]);
    
        $results = ResultCompute::where('course', $validated['programme'])
            ->where('session1', $validated['acad_session'])
            ->where('semester', 'Second')
            ->where('class', $validated['stdLevel'])
            ->get(); 

        $programme = $validated['programme'];
        $acadsession = $validated['acad_session'];
        $stdLevel = $validated['stdLevel']; 
        $semester = 'Second';      
        
        //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => "Semester results summary for {$acadsession} {$programme} {$stdLevel} {$semester} viewed by " . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }
        
        return view('layout.semester-result-summary-view', compact('results','programme','acadsession','stdLevel'));
    }

    public function studentTranscript()
    {
        $user = auth()->user();
        $rolePermission = $user->student_transcript;

        if($rolePermission != 1) {
            return redirect()->back()->with('error', 'You do not have permission to this module.');
        }
        
         if ($user->user_type_status == 1 || $user->department == "ICT") {
            // Superadmin or ICT department → see all programmes
            $programmes = CourseStudyAll::orderBy('department', 'asc')->get();
        } else {
            // Other users → only see their department’s programmes
            $programmes = CourseStudyAll::where('dept', $user->department)
                ->orderBy('department', 'asc')
                ->get();
        }
        $allLevel = StudentLevel::all();        

        return view('results.student_transcript', compact('programmes','allLevel'));
    }

    public function studentTranscriptAction(Request $request)
    {
        // Validate the request
        $request->validate([
            'programme' => 'required|string',
            'acad_session' => 'required|integer'
        ]);

        $programme = $request->programme;
        $admissionYear = $request->acad_session;
        // Fetch students who match the given programme and admission year
        $students = Registration::where('course', $programme)
            ->where('admission_year', $admissionYear)
            ->orderBy('admission_no', 'asc')
            ->get();

            //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => "Student Transcript for {$admissionYear} {$programme} viewed by " . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }

        // Return view with students
        return view('results.student_transcript_view', compact('students','programme', 'admissionYear'));
    }

    public function studentTranscriptPreview(Request $request)
    {
        $validated = $request->validate([
            'stdLevel' => 'required|string',
            'acad_session' => 'required|string',
            'programme' => 'required|string',
            'admission_no' => 'required|string',
        ]);
    
        $level = $validated['stdLevel'];
        $acadSession = $validated['acad_session'];
        $programme = $validated['programme'];
        $admissionNo = $validated['admission_no'];
    
        $courseStudy = CourseStudy::where('dept_name', $programme)->first();
        $courseDuration = $courseStudy->dept_duration;
    
        if ($courseDuration == 2 && $level == '100') {
            $levels = ['100', '200'];
        } elseif ($courseDuration == 2 && $level == 'NDI') {
            $levels = ['NDI', 'NDII'];
        } elseif ($courseDuration == 2 && $level == 'HNDI') {
            $levels = ['HNDI', 'HNDII'];
        } elseif ($courseDuration == 3 && $level == '100') {
            $levels = ['100', '200', '300'];
        }
    
        $semesters = ['First', 'Second'];
        $allSemesters = [];
    
        foreach ($levels as $lvl) {
            foreach ($semesters as $sem) {
                $results = ResultCompute::where('course', $programme)
                    ->where('session1', $acadSession)
                    ->where('admission_no', $admissionNo)
                    ->where('class', $lvl)
                    ->where('semester', $sem)
                    ->get();
    
                if ($results->isEmpty()) continue;
    
                $studentData = $results->map(function ($item) use ($courseDuration) {
                    return [
                        'stusurname' => $item->student_full_name,
                        'stuno' => $item->admission_no,
                        'class' => $item->class,
                        'coursekeep' => $item->course,
                        'studpicture' => $item->picture_dir,
                        'totalGradePoints' => $item->total_grade_point,
                        'totalUnits' => $item->total_course_unit,
                        'totalGPA' => $item->gpa,
                        'gpa1' => $item->gpa1 ?? 0.0,
                        'gpa2' => $item->gpa2 ?? 0.0,
                        'cgpa' => $item->cgpa ?? 0.0,
                        'cgpa1' => $item->cgpa1 ?? 0.0,
                        'cgpa2' => $item->cgpa2 ?? 0.0,
                        'cgpa3' => $item->cgpa3 ?? 0.0,
                        'totalcgpa' => $item->total_cgpa ?? 0.0,
                        'letterGrade' => $item->subjectgrade1,
                        'remarks' => $item->remark,
                        'failedRemarks' => $item->failed_course,
                        'ctitles' => array_map(fn($i) => $item->{"ctitle{$i}"} ?? null, range(1, 17)),
                        'subjects' => array_map(fn($i) => $item->{"subject{$i}"} ?? null, range(1, 16)),
                        'subjectGrades' => array_map(fn($i) => $item->{"subjectgrade{$i}"} ?? null, range(1, 17)),
                        'units' => array_map(fn($i) => $item->{"unit{$i}"} ?? null, range(1, 18)),
                        'scores' => array_map(fn($i) => $item->{"score{$i}"} ?? null, range(1, 19)),
                        'courseDuration' => $courseDuration, 
                    ];
                });
    
                $allSemesters[] = [
                    'level' => $lvl,
                    'semester' => $sem,
                    'studentData' => $studentData,
                ];
            }
        }
    
        $grading = GradingSystem::first();
        $hod = hod::where('course', $programme)->first();
    
        $grades = [
            ['min' => $grading->grade01, 'max' => $grading->grade02, 'unit' => $grading->unit01, 'letter_grade' => $grading->lgrade1],
            ['min' => $grading->grade11, 'max' => $grading->grade12, 'unit' => $grading->unit02, 'letter_grade' => $grading->lgrade2],
            ['min' => $grading->grade21, 'max' => $grading->grade22, 'unit' => $grading->unit03, 'letter_grade' => $grading->lgrade3],
            ['min' => $grading->grade31, 'max' => $grading->grade32, 'unit' => $grading->unit04, 'letter_grade' => $grading->lgrade4],
            ['min' => $grading->grade41, 'max' => $grading->grade42, 'unit' => $grading->unit05, 'letter_grade' => $grading->lgrade5],
            ['min' => $grading->grade51, 'max' => $grading->grade52, 'unit' => $grading->unit06, 'letter_grade' => $grading->lgrade6],
        ];


         //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => "Student({$admissionNo}) Transcript viewed by " . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }
    
        return view('results.student_full_transcript', compact('allSemesters', 'grades', 'hod'));
    
    }

    public function cgpaSummary()
    {
        // return redirect()->route('page-development'); 
        $user = auth()->user();
        $rolePermission = $user->cgpa_summary;

        if($rolePermission != 1) {
            return redirect()->back()->with('error', 'You do not have permission to this module.');
        }
        
        if ($user->user_type_status == 1 || $user->department == "ICT") {
            // Superadmin or ICT department → see all programmes
            $programmes = CourseStudyAll::orderBy('department', 'asc')->get();
        } else {
            // Other users → only see their department’s programmes
            $programmes = CourseStudyAll::where('dept', $user->department)
                ->orderBy('department', 'asc')
                ->get();
        }
        $allLevel = StudentLevel::all();

        return view('layout.cgpa-summary', compact('programmes','allLevel'));
    }

    public function cgpaSummaryAction(Request $request)
    {
        $validated = $request->validate([
            'programme'     => 'required|string',
            'acad_session'  => 'required|string',
        ]);
    
        $programme = $validated['programme'];
        $acadsession = $validated['acad_session'];
    
        // Get programme info
        $programmeInfo = CourseStudyAll::where('department', $programme)->first();
        if (!$programmeInfo) {
            return back()->with('error', 'Programme not found.');
        }
    
        $startLevel  = strtoupper($programmeInfo->start_level);
        $duration    = (int) $programmeInfo->duration;
    
        // Define all possible sequences
        $allSequences = [
            '100'  => ['100', '200', '300'],
            '200'  => ['200', '300'],
            'NDI'  => ['NDI', 'NDII'],
            'HNDI' => ['HNDI', 'HNDII'],
        ];
    
        $levels = array_slice($allSequences[$startLevel] ?? [], 0, $duration);
        $semesters = ['First', 'Second'];
        $cgpaData = [];
    
        // Fetch distinct students with at least one result
        $students = ResultCompute::where('course', $programme)
            ->where('session1', $acadsession)
            ->select('admission_no', 'student_full_name')
            ->distinct('admission_no')
            ->get();
    
        foreach ($students as $student) {
            $studentCgpaData = [];
            $studentYearly = [];
            $totalGradePoints = 0;
            $totalUnits = 0;
    
            foreach ($levels as $level) {
                $semesterGpas = [];
    
                foreach ($semesters as $semester) {
                    $result = ResultCompute::where('course', $programme)
                        ->where('session1', $acadsession)
                        ->where('class', $level)
                        ->where('semester', $semester)
                        ->where('admission_no', $student->admission_no)
                        ->first();
    
                    if ($result) {
                        $gpa = $result->gpa;
                        $studentCgpaData[] = [
                            'level'     => $level,
                            'semester'  => $semester,
                            'gpa'       => $gpa,
                            'cgpa'      => $result->cgpa ?? null,
                            'available' => true,
                        ];
    
                        // Accumulate totals for final CGPA
                        if ($result->total_grade_point && $result->total_course_unit) {
                            $totalGradePoints += $result->total_grade_point;
                            $totalUnits += $result->total_course_unit;
                        }
                        $semesterGpas[] = $gpa;
                    } else {
                        // Optional: include empty entry for view consistency
                        $studentCgpaData[] = [
                            'level'     => $level,
                            'semester'  => $semester,
                            'gpa'       => null,
                            'cgpa'      => null,
                            'available' => false,
                        ];
                    }
                }
    
                // Compute yearly CGPA for this level
                if (count($semesterGpas) === 2) {
                    $studentYearly[$level] = array_sum($semesterGpas) / 2;
                } elseif (count($semesterGpas) === 1) {
                    $studentYearly[$level] = $semesterGpas[0];
                } else {
                    $studentYearly[$level] = null;
                }
            }
    
            // Compute final CGPA (weighted)
            $studentFinalCgpa = $totalUnits > 0 ? $totalGradePoints / $totalUnits : null;
    
            $cgpaData[$student->admission_no] = [
                'student'             => $student,
                'semesters'           => $studentCgpaData,
                'yearly'              => $studentYearly,
                'final'               => $studentFinalCgpa,
                'total_grade_points'  => $totalGradePoints,
                'total_course_units'  => $totalUnits,
            ];
        }
    
        // Log Activity
        if (auth()->check()) {
            \App\Models\LogActivity::create([
                'user_id'       => auth()->id(),
                'ip_address'    => request()->ip(),
                'activity'      => "CGPA summary for {$acadsession} {$programme} viewed by "
                                    . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                'activity_date' => now(),
            ]);
        }
    
        return view('layout.cgpa-summary-view', compact(
            'cgpaData',
            'programme',
            'acadsession',
            'levels',
            'semesters'
        ));
    }


    public function resultResit(Request $request)
    {
        $validatedData = $request->validate([
            'stdLevel'     => 'required|string',
            'semester'     => 'required|string',
            'acad_session' => 'required|string',
            'programme'    => 'required|string',
        ]);

        $currentLevel   = (int) $validatedData['stdLevel'];
        $currentSemester = ucfirst(strtolower($validatedData['semester']));
        $acadSession    = $validatedData['acad_session'];
        $programme      = $validatedData['programme'];

        // 🔁 Determine previous level and semester
        if ($currentSemester === 'First') {
            $previousSemester = 'Second';
            $previousLevel = $currentLevel - 100;
        } else {
            $previousSemester = 'First';
            $previousLevel = $currentLevel;
        }

        // Check course study
        $courseStudy = CourseStudy::where('dept_name', $programme)->first();
        $courseDuration = $courseStudy->dept_duration ?? null;

        // Fetch students
        $students = Registration::where('course', $programme)
            ->where('admission_year', $acadSession)
            ->get();

        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'Students unavailable');
        }

        $studentsWithFailedCourses = [];

        foreach ($students as $student) {
            $failed = DB::table('result_computes')
                ->where('admission_no', $student->admission_no)
                ->where('class', $previousLevel)
                ->where('semester', $previousSemester)
                ->where('session1', $acadSession)
                ->first();

            if ($failed && !empty($failed->failed_course)) {
                $failedCourses = array_map('trim', explode(',', $failed->failed_course));
                $studentsWithFailedCourses[] = [
                    'student' => $student,
                    'failed_courses' => $failedCourses,
                    'previous_level' => $previousLevel,
                    'previous_semester' => $previousSemester,
                ];
            }
        }

        if (empty($studentsWithFailedCourses)) {
            return redirect()->back()->with('error', 'No failed courses found for selected criteria.');
        }

        return view('layout.result-resit', compact(
            'studentsWithFailedCourses', 'programme', 'acadSession', 'currentLevel', 'currentSemester'
        ));
    }

    public function processResit(Request $request)
    {
        //dd($request->all());

        $validated = $request->validate([
            'admission_no' => 'required|exists:registrations,admission_no',
            'currentLevel'   => 'required|string',
            'currentSemester'=> 'required|string',
            'programme'      => 'required|string',
            'acadSession'    => 'required|string',
        ]);


        // return response()->json([$validated]);
        $studentId       = $validated['admission_no'];
        $currentLevel    = $validated['currentLevel'];
        $currentSemester = ucfirst(strtolower($validated['currentSemester']));
        $programme = $validated['programme'];
        $acadSession = $validated['acadSession'];

        // Fetch student
        $student = Registration::where('admission_no', $studentId);
        if (!$student) {
            return back()->with('error', 'Student not found.');
        }

        // Check if result exists for current level/semester
        $result = Result::where('admission_no', $studentId)
                        ->where('class', $currentLevel)
                        ->where('semester', $currentSemester)
                        ->first();

        // If result does not exist, call function to generate result
        if (!$result) {
            $this->generateResultForLevel($programme, $acadSession, $currentLevel, $currentSemester); // <--- Custom function
            $result = Result::where('admission_no', $studentId)
                            ->where('class', $currentLevel)
                            ->where('semester', $currentSemester)
                            ->first();

            if (!$result) {
                return back()->with('error', "Results not yet processed for {$currentLevel}/{$currentSemester}.");
            }
        }

        // Determine previous semester and level
        $previousSemester = strtolower($currentSemester) === 'second' ? 'first' : 'second';
        $previousLevel = strtolower($currentSemester) === 'second'
            ? $currentLevel
            : ((int)$currentLevel - 100); // if first semester, previous level is one level before

        if ($previousLevel < 100) {
            return back()->with('info', 'No previous level to fetch failed courses from.');
        }

        // Fetch failed courses from result_computes (previous level/semester)
        $compute = ResultCompute::where('admission_no', $studentId)
            ->where('class', $previousLevel)
            ->where('semester', ucfirst($previousSemester))
            ->first();

        if (!$compute || !$compute->failed_course) {
            return back()->with('info', 'No failed courses found for previous level/semester.');
        }

        $failedCourses = array_map('trim', explode(',', $compute->failed_course));

        // Get existing subjects to avoid duplicates
        $existingSubjects = [];
        for ($i = 1; $i <= 15; $i++) {
            if (!empty($result["ctitle$i"])) {
                $existingSubjects[] = strtoupper(trim($result["ctitle$i"]));
            }
        }

        // Append failed courses (non-duplicate)
        $added = 0;
        $nextIndex = count($existingSubjects) + 1;

        foreach ($failedCourses as $courseCode) {
            $courseCode = strtoupper(trim($courseCode));
            if (in_array($courseCode, $existingSubjects)) {
                continue;
            }

            if ($nextIndex > 15) break;

            $course = Course::where('course_code', $courseCode)->first();
            if (!$course) continue;

            $result->{"ctitle$nextIndex"} = $course->course_code;
            $result->{"unit$nextIndex"}   = $course->course_unit;
            $result->{"subject$nextIndex"}= $course->course_title;
            $result->{"score$nextIndex"}  = 0;

            $added++;
            $nextIndex++;
        }

        $result->no_of_course = ($result->no_of_course ?? 0) + $added;
        $result->save();

        if ($added === 0) { 
            return back()->with('error', 'All failed courses from the previous level/semester have already been added.');
        }

        //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => "Student result resit ($added failed course(s) added successfully to {$currentLevel}/{$currentSemester}) by " . auth()->user()->last_name . ' ' . auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }
        
        return back()->with('success', "$added failed course(s) added successfully to {$currentLevel}/{$currentSemester}.");
    }

    protected function generateResultForLevel($programme, $acadSession, $currentLevel, $currentSemester)
    {
        $user = auth()->user();      

        $admissionYear = $acadSession;
        $programme = $programme;
        $stdLevel = $currentLevel;
        $semester = $currentSemester;
        $year = $acadSession;

        // Check curriculum
        $curriculumExist = Course::where('course', $programme)->exists();
        if (!$curriculumExist) {
            return redirect()->back()->with('error', 'Curriculum for this course is unavailable.');
        }

        // Get registered students
        $students = Registration::where('course', $programme)
            // ->where('class', $stdLevel)
            ->where('admission_year', $year)
            ->get();
        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'No students found for this academic session.');
        }

        // Get assigned courses
        $courses = Course::where('course', $programme)
            ->where('level', $stdLevel)
            ->where('semester', $semester)
            ->get();

        // Get existing results
        $existingResults = Result::where('course', $programme)
            ->where('class', $stdLevel)
            ->where('session1', $year)
            ->where('semester', $semester)
            ->get();

        //  If results exist, ensure new students are added
        if ($existingResults->isNotEmpty()) {
            $existingAdmissionNumbers = $existingResults->pluck('admission_no')->toArray();

            foreach ($students as $student) {
                if (!in_array($student->admission_no, $existingAdmissionNumbers)) {
                    // Create result entry for the student not in result table
                    $resultData = new Result();
                    $resultData->admission_no = $student->admission_no;
                    $resultData->surname = $student->surname;
                    $resultData->first_name = $student->first_name;
                    $resultData->other_name = $student->other_name;
                    $resultData->semester = $semester;
                    $resultData->course = $programme;
                    $resultData->class = $stdLevel;
                    $resultData->session1 = $year;
                    $resultData->picture_dir = $student->picture_dir;

                    $courseIndex = 1;
                    foreach ($courses as $course) {
                        $resultData->{'subject' . $courseIndex} = $course->course_title;
                        $resultData->{'ctitle' . $courseIndex} = $course->course_code;
                        $resultData->{'unit' . $courseIndex} = $course->course_unit;
                        $resultData->{'score' . $courseIndex} = 0;
                        $courseIndex++;
                    }

                    $resultData->no_of_course = $courses->count();
                    $resultData->save();

                    // Add new result to existing collection
                    $existingResults->push($resultData);
                }
            }

            // Prepare result scores
            $studentScores = [];
            foreach ($existingResults as $result) {
                foreach ($courses as $course) {
                    $courseIndex = $courses->search(function ($item) use ($course) {
                        return $item->course_title === $course->course_title;
                    }) + 1;

                    $studentScores[$result->admission_no][$course->id] = $result->{'score' . $courseIndex} ?? 0;
                }
            }
            
        }

        if ($existingResults->isEmpty()) {
           //  If no results exist, create result entries for all
            foreach ($students as $student) {
                $resultData = new Result();
                $resultData->admission_no = $student->admission_no;
                $resultData->surname = $student->surname;
                $resultData->first_name = $student->first_name;
                $resultData->other_name = $student->other_name;
                $resultData->semester = $semester;
                $resultData->course = $programme;
                $resultData->class = $stdLevel;
                $resultData->session1 = $year;
                $resultData->picture_dir = $student->picture_dir;

                $courseIndex = 1;
                foreach ($courses as $course) {
                    $resultData->{'subject' . $courseIndex} = $course->course_title;
                    $resultData->{'ctitle' . $courseIndex} = $course->course_code;
                    $resultData->{'unit' . $courseIndex} = $course->course_unit;
                    $resultData->{'score' . $courseIndex} = 0;
                    $courseIndex++;
                }

                $resultData->no_of_course = $courses->count();
                $resultData->save();
            }
        
        }
    }

    public function fetchFailedCourses(Request $request)
    {
        $admissionNo = $request->admission_no;
        $level = $request->level;
        $semester = $request->semester;
        $admissionYear = $request->admissionYear;

        // ✅ Check if computation exists first
        $computationExists = DB::table('result_computes')
            ->where('class', $level)
            ->where('semester', $semester)
            ->where('session1', $admissionYear)
            ->exists();

        if (!$computationExists) {
            return response()->json(['failedCourses' => []]);
        }

        // ✅ Get failed courses for CURRENT level & semester
        $computedResult = DB::table('result_computes')
            ->where('admission_no', $admissionNo)
            ->where('class', $level)
            ->where('semester', $semester)
            ->where('session1', $admissionYear)
            ->first();

        if (!$computedResult || empty($computedResult->failed_course)) {
            return response()->json(['failedCourses' => []]);
        }

        $failedCourses = array_map('trim', explode(',', $computedResult->failed_course));

        // ✅ Get current result entry
        $currentResult = DB::table('results')
            ->where('admission_no', $admissionNo)
            ->where('class', $level)
            ->where('semester', $semester)
            ->where('session1', $admissionYear)
            ->first();

        if (!$currentResult) {
            return response()->json(['failedCourses' => []]);
        }

        $filtered = [];

        foreach ($failedCourses as $failedCourse) {
            for ($i = 1; $i <= 50; $i++) {

                $ctitleKey = 'ctitle' . $i;
                $scoreKey = 'score' . $i;
                $subjectKey = 'subject' . $i;

                if (
                    isset($currentResult->$ctitleKey) &&
                    strtoupper(trim($currentResult->$ctitleKey)) === strtoupper($failedCourse)
                ) {
                    $filtered[] = [
                        'course_code' => $failedCourse,
                        'current_score' => $currentResult->$scoreKey,
                        'subject' => $currentResult->$subjectKey,
                        'index' => $i,
                    ];
                    break;
                }
            }
        }

        return response()->json(['failedCourses' => $filtered]);
    }


   public function saveResitScores(Request $request)
    {
        \Log::info('Incoming Resit Scores Request:', $request->all());

        $validated = $request->validate([
            'resit_scores' => 'required|array',
            'resit_scores.*.course_code' => 'required|string',
            'resit_scores.*.resit_score' => 'required|numeric|min:0|max:100',
            'student_id' => 'required|string',
            'level' => 'required|string',
            'semester' => 'required|string',
            'admission_year' => 'required|string',
        ]);

        $studentId     = $validated['student_id'];
        $level         = $validated['level'];
        $semester      = $validated['semester'];
        $admissionYear = $validated['admission_year'];

        // Get student result record
        $result = DB::table('results')
            ->where('admission_no', $studentId)
            ->where('class', $level)
            ->where('semester', $semester)
            ->where('session1', $admissionYear)
            ->first();

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Result record not found.'
            ]);
        }

        foreach ($validated['resit_scores'] as $resitData) {

            $courseCode = strtoupper(trim($resitData['course_code']));
            $resitScore = $resitData['resit_score'];

            $columnIndex = null;
            $courseTitle = null;
            $failedScore = null;

            // 🔎 Find the course column dynamically
            for ($i = 1; $i <= 50; $i++) {

                $ctitleCol = 'ctitle' . $i;
                $scoreCol  = 'score' . $i;
                $subjectCol = 'subject' . $i;

                if (
                    isset($result->$ctitleCol) &&
                    strtoupper(trim($result->$ctitleCol)) === $courseCode
                ) {
                    $columnIndex = $i;
                    $courseTitle = $result->$subjectCol ?? null;
                    $failedScore = $result->$scoreCol ?? 0;
                    break;
                }
            }

            if ($columnIndex) {

                $scoreCol = 'score' . $columnIndex;

                // ✅ 1. Update main results table
                DB::table('results')
                    ->where('admission_no', $studentId)
                    ->where('class', $level)
                    ->where('semester', $semester)
                    ->where('session1', $admissionYear)
                    ->update([$scoreCol => $resitScore]);

                // ✅ 2. Insert into result_resits table
                DB::table('result_resits')->insert([
                    'admission_no' => $studentId,
                    'student_name' => trim(
                        ($result->surname ?? '') . ' ' .
                        ($result->first_name ?? '') . ' ' .
                        ($result->other_name ?? '')
                    ),
                    'class'        => $level,
                    'semester'     => $semester,
                    'course_title' => $courseTitle,
                    'course_code'  => $courseCode,
                    'failed_score' => $failedScore,
                    'resit_score'  => $resitScore,
                    'session1'     => $admissionYear,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }
        }

        // Log Activity
        if (auth()->check()) {
            \App\Models\LogActivity::create([
                'user_id' => auth()->id(),
                'ip_address' => request()->ip(),
                'activity' => "Student({$studentId}) resit scores updated by "
                    . auth()->user()->last_name . ' '
                    . auth()->user()->first_name,
                'activity_date' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Resit scores updated and recorded successfully.'
        ]);
    }


    public function resultEntrySummary(Request $request)
    {
        // Log::info('fetchResultSummary called');
        // Log::info('Payload received', $request->all());

        $session = $request->input('session1');

        if (!$session) {
            return response()->json(['error' => 'Session is required'], 422);
        }

        // Fetch programmes with their start_level and duration
        $programmes = DB::table('course_study_all')
            ->select('department', 'start_level', 'duration')
            ->distinct()
            ->get();

        $semesters = ['First', 'Second'];

        // Get all existing results for the session
        $existing = DB::table('results')
            ->select('course', 'class', 'semester', 'session1')
            ->where('session1', $session)
            ->whereNotNull('course')
            ->whereNotNull('class')
            ->whereNotNull('semester')
            ->distinct()
            ->get()
            ->map(function ($row) {
                return strtolower($row->course.'-'.$row->class.'-'.$row->semester);
            })
            ->toArray();

        $data = [];

        foreach ($programmes as $programme) {
            // Dynamically generate levels based on start_level + duration
            $levels = $this->generateLevels($programme->start_level, $programme->duration);

            foreach ($levels as $level) {
                foreach ($semesters as $semester) {
                    $key = strtolower($programme->department.'-'.$level.'-'.$semester);
                    $available = in_array($key, $existing);

                    $data[] = [
                        'programme' => $programme->department,
                        'level'     => $level,
                        'semester'  => $semester,
                        'session'   => $session,
                        'available' => $available,
                    ];
                }
            }
        }

        // Log::info('Existing results', ['session' => $session, 'data' => $existing]);

        return view('results.summary-modal', compact('data', 'session'));
    }

    public function fetchResultSummary(Request $request)
    {      
        $session = $request->input('session1');

        if (!$session) {
            return response()->json(['error' => 'Session is required'], 422);
        }

        // Fetch programmes with their start_level and duration
        $programmes = DB::table('course_study_all')
            ->select('department', 'start_level', 'duration')
            ->distinct()
            ->get();

        $semesters = ['First', 'Second'];

        // Get all existing results for the session
        $existing = DB::table('result_computes')
            ->select('course', 'class', 'semester', 'session1')
            ->where('session1', $session)
            ->whereNotNull('course')
            ->whereNotNull('class')
            ->whereNotNull('semester')
            ->distinct()
            ->get()
            ->map(function ($row) {
                return strtolower($row->course.'-'.$row->class.'-'.$row->semester);
            })
            ->toArray();

        $data = [];

        foreach ($programmes as $programme) {
            // Dynamically generate levels based on start_level + duration
            $levels = $this->generateLevels($programme->start_level, $programme->duration);

            foreach ($levels as $level) {
                foreach ($semesters as $semester) {
                    $key = strtolower($programme->department.'-'.$level.'-'.$semester);
                    $available = in_array($key, $existing);

                    $data[] = [
                        'programme' => $programme->department,
                        'level'     => $level,
                        'semester'  => $semester,
                        'session'   => $session,
                        'available' => $available,
                    ];
                }
            }
        }

        Log::info('Existing results', ['session' => $session, 'data' => $existing]);

        return view('results.summary-modal-compute', compact('data', 'session'));
    }

    /**
     * Generate levels based on start level and duration
     */
    private function generateLevels($start, $duration)
    {
        $levels = [];

        // Handle numeric levels (100, 200, 300, etc.)
        if (is_numeric($start)) {
            $start = (int) $start;
            for ($i = 0; $i < $duration; $i++) {
                $levels[] = (string) ($start + ($i * 100));
            }
        } else {
            // Handle non-numeric: NDI, HNDI
            $map = [
                'NDI'   => ['NDI', 'NDII'],
                'HNDI'  => ['HNDI', 'HNDII'],
            ];

            if (isset($map[$start])) {
                $levels = array_slice($map[$start], 0, $duration);
            }
        }

        return $levels;
    }

    public function getPassMark()
    {
        $record = ResultPassMark::first();

        return response()->json([
            'pass_mark' => $record ? $record->pass_mark : 0
        ]);
    }

    public function savePassMark(Request $request)
    {
        $request->validate([
            'pass_mark' => 'required|numeric|min:0'
        ]);

        ResultPassMark::updateOrCreate(
            ['id' => 1], 
            ['pass_mark' => $request->pass_mark]
        );

        //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => 'Grading System pass-mark set by ' . auth()->user()->last_name . ' '. auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }

        return response()->json([
            'success' => true,
            'message' => 'Pass mark saved successfully.'
        ]);
    }


    public function deleteResults(Request $request)
    {
        $programme = $request->input('programme');
        $admissionYear = $request->input('admission_year');
        $level = $request->input('level');
        $semester = $request->input('semester');
    
        $deleted = Result::where('course', $programme)
            ->where('session1', $admissionYear)
            ->where('class', $level)
            ->where('semester', $semester)
            ->delete();
            
            //---Log Activity------
                if (auth()->check()) {
                    \App\Models\LogActivity::create([
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'activity' => 'Results deleted by ' . auth()->user()->last_name . ' '. auth()->user()->first_name,
                        'activity_date' => now(),
                    ]);
                }
    
        return response()->json([
            'message' => $deleted ? 'Results deleted successfully.' : 'No results found to delete.'
        ]);
    }



    /** Bulk results: admin/superadmin only, with the same programme scope as Result Entry. */
    private function bulkResultSelection(Request $request): array
    {
        $data = $request->validate([
            'programme' => 'required|string|exists:course_study_all,department',
            'acad_session' => 'required|integer|min:2000|max:2100', // admission cohort year
            'curriculum_session' => ['required', 'regex:/^20\d{2}\/20\d{2}$/'],
            'stdLevel' => 'required|in:100,200,300,NDI,NDII,HNDI,HNDII',
            'semester' => 'required|in:First,Second,FIRST,SECOND',
        ]);
        $data['semester'] = ucfirst(strtolower($data['semester']));
        $user = auth()->user();
        abort_unless($user && (int) $user->result_entry === 1, 403);
        abort_unless(in_array((int) $user->user_type_status, [1, 2], true), 403);
        if ((int) $user->user_type_status !== 1 && $user->department !== 'ICT') {
            abort_unless(CourseStudyAll::where('department', $data['programme'])
                ->where('dept', $user->department)->exists(), 403);
        }
        [$start, $end] = array_map('intval', explode('/', $data['curriculum_session']));
        if ($end !== $start + 1) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'curriculum_session' => 'Select a valid consecutive academic session.',
            ]);
        }
        return $data;
    }

    private function bulkResultIsLocked(array $data): bool
    {
        $filters = [
            'course' => $data['programme'],
            'class' => $data['stdLevel'],
            'semester' => $data['semester'],
            'session1' => $data['acad_session'],
        ];
        // Existing raw records count as entered even if every score is currently zero.
        // This deliberately prevents overwriting manually created empty result rows.
        return Result::where($filters)->exists() || ResultCompute::where($filters)->exists();
    }

    private function bulkResultCourses(array $data)
    {
        $courses = Course::where('course', $data['programme'])
            ->where('session1', $data['curriculum_session'])
            ->where('level', $data['stdLevel'])
            ->whereRaw('LOWER(semester) = ?', [strtolower($data['semester'])])
            ->orderBy('course_code')->get();
        if ($courses->isEmpty()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'curriculum_session' => 'No courses exist for the selected programme, curriculum session, level and semester.',
            ]);
        }
        if ($courses->count() > 50) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'curriculum_session' => 'More than 50 courses found. The current result table supports at most 50 score slots.',
            ]);
        }
        $codes = $courses->map(fn ($c) => strtoupper(preg_replace('/\s+/', '', trim((string) $c->course_code))));
        if ($codes->contains('') || $codes->unique()->count() !== $codes->count()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'curriculum_session' => 'Curriculum has missing or duplicate course codes. Correct it before continuing.',
            ]);
        }
        return $courses;
    }

    private function bulkResultStudents(array $data)
    {
        $students = Registration::where('course', $data['programme'])
            ->where('admission_year', $data['acad_session'])
            ->orderBy('admission_no')->get();
        if ($students->isEmpty()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'acad_session' => 'No registered students found for this admission cohort.',
            ]);
        }
        $admissions = $students->pluck('admission_no')->map(fn ($v) => trim((string) $v));
        if ($admissions->contains('') || $admissions->unique()->count() !== $admissions->count()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'acad_session' => 'Missing or duplicate student matric numbers detected.',
            ]);
        }
        return $students;
    }

    public function bulkResultStatus(Request $request)
    {
        $data = $this->bulkResultSelection($request);
        $locked = $this->bulkResultIsLocked($data);
        $courses = $this->bulkResultCourses($data);
        $students = $this->bulkResultStudents($data);
        return response()->json([
            'available' => !$locked,
            'locked' => $locked,
            'message' => $locked
                ? 'A result entry or computation already exists for this selection. Bulk download and upload are disabled.'
                : 'Ready: ' . $students->count() . ' students and ' . $courses->count() . ' courses.',
        ]);
    }

    public function bulkResultDownload(Request $request)
    {
        $data = $this->bulkResultSelection($request);
        abort_if($this->bulkResultIsLocked($data), 409,
            'Bulk download is disabled because results have already been entered or computed.');
        $courses = $this->bulkResultCourses($data);
        $students = $this->bulkResultStudents($data);

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Scores');
        $headers = ['Matric Number', 'Surname', 'First Name', 'Other Name'];
        foreach ($courses as $course) $headers[] = trim((string) $course->course_code);
        foreach ($headers as $index => $label) {
            $sheet->setCellValue([ $index + 1, 1 ], $label);
        }
        $sheet->getStyle('A1:' . $sheet->getHighestColumn() . '1')->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle('A1:' . $sheet->getHighestColumn() . '1')->getFill()
            ->setFillType('solid')->getStartColor()->setARGB('FF23643A');
        $sheet->freezePane('E2');
        $sheet->setAutoFilter('A1:' . $sheet->getHighestColumn() . '1');
        foreach (['A'=>23,'B'=>22,'C'=>20,'D'=>20] as $column=>$width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }
        for ($col = 5; $col <= count($headers); $col++) {
            $sheet->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col))->setWidth(15);
        }
        foreach ($students as $index => $student) {
            $row = $index + 2;
            foreach (['admission_no','surname','first_name','other_name'] as $column => $attribute) {
                $sheet->setCellValueExplicit([ $column + 1, $row ],
                    (string) ($student->{$attribute} ?? ''),
                    \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            }
        }
        if ($students->count() > 0) {
            $scoreRange = 'E2:' . $sheet->getHighestColumn() . ($students->count() + 1);
            $validation = $sheet->getCell('E2')->getDataValidation();
            $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_DECIMAL);
            $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false)->setShowErrorMessage(true);
            $validation->setErrorTitle('Invalid score')->setError('Enter a score between 0 and 100.');
            $validation->setOperator(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::OPERATOR_BETWEEN);
            $validation->setFormula1('0')->setFormula2('100');
            for ($r=2; $r <= $students->count()+1; $r++) {
                for ($c=5; $c<=count($headers); $c++) {
                    $sheet->getCell([$c,$r])->setDataValidation(clone $validation);
                }
            }
        }
        $meta = $spreadsheet->createSheet();
        $meta->setTitle('Template Info');
        $metadata = [
            ['Template','OYSCOHEST BULK RESULT v1'],
            ['Programme',$data['programme']],
            ['Admission Year',(string)$data['acad_session']],
            ['Curriculum Session',$data['curriculum_session']],
            ['Level',$data['stdLevel']],
            ['Semester',$data['semester']],
            ['Instructions','Enter 0-100 in every course cell. Do not change student identifiers or course headers.'],
        ];
        foreach ($metadata as $index => $entry) {
            $meta->setCellValue('A'.($index+1),$entry[0]);
            $meta->setCellValueExplicit('B'.($index+1),$entry[1],\PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        }
        $meta->getColumnDimension('A')->setWidth(25);
        $meta->getColumnDimension('B')->setWidth(90);
        $spreadsheet->setActiveSheetIndex(0);
        $filename = 'bulk_scores_' . preg_replace('/[^A-Za-z0-9_-]/','_', $data['programme'])
            . '_' . $data['stdLevel'] . '_' . $data['semester'] . '_' . $data['acad_session'] . '.xlsx';
        $temp = tempnam(sys_get_temp_dir(), 'oybulk_');
        try {
            (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet))->save($temp);
            return response()->download($temp, $filename)->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            @unlink($temp);
            throw $e;
        } finally {
            $spreadsheet->disconnectWorksheets();
        }
    }

    public function bulkResultUpload(Request $request)
    {
        $data = $this->bulkResultSelection($request);
        $request->validate(['file' => 'required|file|mimes:xlsx|max:5120']);
        // Check the lock before parsing, then again inside the transaction.
        abort_if($this->bulkResultIsLocked($data), 409, 'Results already exist. Bulk upload disabled.');
        $courses = $this->bulkResultCourses($data);
        $students = $this->bulkResultStudents($data);
        $file = $request->file('file');
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $reader->setReadDataOnly(true);
        $workbook = $reader->load($file->getRealPath());
        try {
            if (!$workbook->sheetNameExists('Scores') || !$workbook->sheetNameExists('Template Info')) {
                throw \Illuminate\Validation\ValidationException::withMessages(['file' => 'Invalid template: expected Scores and Template Info sheets.']);
            }
            $info = $workbook->getSheetByName('Template Info');
            $expected = [
                'B1'=>'OYSCOHEST BULK RESULT v1', 'B2'=>$data['programme'],
                'B3'=>(string)$data['acad_session'], 'B4'=>$data['curriculum_session'],
                'B5'=>$data['stdLevel'], 'B6'=>$data['semester'],
            ];
            foreach ($expected as $cell => $value) {
                if (trim((string)$info->getCell($cell)->getValue()) !== $value) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['file' => 'Template does not match the selected programme, session, cohort, level or semester.']);
                }
            }
            $sheet = $workbook->getSheetByName('Scores');
            $headers = ['Matric Number','Surname','First Name','Other Name'];
            foreach ($courses as $course) $headers[] = trim((string)$course->course_code);
            if ($sheet->getHighestColumn() !== \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headers))) {
                throw \Illuminate\Validation\ValidationException::withMessages(['file' => 'Unexpected columns. Do not add or remove course columns.']);
            }
            foreach ($headers as $col=>$header) {
                if (trim((string)$sheet->getCell([$col+1,1])->getValue()) !== $header) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['file' => 'Course headings have been changed or reordered.']);
                }
            }
            $studentMap = $students->keyBy(fn ($s) => trim((string)$s->admission_no));
            $records = [];
            $last = $sheet->getHighestRow();
            if ($last !== $students->count()+1) {
                throw \Illuminate\Validation\ValidationException::withMessages(['file' => 'Student row count differs from registration records.']);
            }
            for ($row=2;$row<=$last;$row++) {
                $admission = trim((string)$sheet->getCell([1,$row])->getValue());
                if (!$studentMap->has($admission) || isset($records[$admission])) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['file' => "Unknown or repeated matric number on row {$row}."]);
                }
                $student = $studentMap->get($admission);
                foreach (['surname','first_name','other_name'] as $i=>$field) {
                    if (trim((string)$sheet->getCell([$i+2,$row])->getValue()) !== trim((string)($student->{$field} ?? ''))) {
                        throw \Illuminate\Validation\ValidationException::withMessages(['file' => "Student details changed on row {$row}."]);
                    }
                }
                $scores = [];
                foreach ($courses as $i=>$course) {
                    $cell = $sheet->getCell([$i+5,$row]);
                    if ($cell->isFormula()) {
                        throw \Illuminate\Validation\ValidationException::withMessages(['file' => "Formulas are not permitted (row {$row})."]);
                    }
                    $value=$cell->getValue();
                    if ($value === null || $value === '' || !is_numeric($value) || (float)$value<0 || (float)$value>100) {
                        throw \Illuminate\Validation\ValidationException::withMessages(['file' => "Invalid/missing score on row {$row}: {$course->course_code} (0-100 required)."]);
                    }
                    $scores[]=(float)$value;
                }
                $records[$admission]=$scores;
            }
            DB::transaction(function () use ($data,$studentMap,$courses,$records) {
                // Lock scope against concurrent bulk imports. Locks a cohort's registration rows
                // (unlike an empty results table, these rows already exist).
                Registration::where('course',$data['programme'])
                    ->where('admission_year',$data['acad_session'])
                    ->orderBy('id')->lockForUpdate()->get();
                if ($this->bulkResultIsLocked($data)) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['file'=>'Result entry/computation already exists; import cancelled.']);
                }
                foreach ($records as $admission=>$scores) {
                    $student=$studentMap->get($admission);
                    $result=new Result();
                    $result->admission_no=$admission;
                    $result->surname=$student->surname;
                    $result->first_name=$student->first_name;
                    $result->other_name=$student->other_name;
                    $result->picture_dir=$student->picture_dir;
                    $result->course=$data['programme'];
                    $result->class=$data['stdLevel'];
                    $result->semester=$data['semester'];
                    $result->session1=$data['acad_session']; // Existing results schema stores admission cohort
                    $result->no_of_course=$courses->count();
                    foreach ($courses as $i=>$course) {
                        $slot=$i+1;
                        $result->{"subject{$slot}"}=$course->course_title;
                        $result->{"ctitle{$slot}"}=$course->course_code;
                        $result->{"unit{$slot}"}=$course->course_unit;
                        $result->{"score{$slot}"}=$scores[$i];
                    }
                    $result->save();
                }
                \App\Models\LogActivity::create([
                    'user_id'=>auth()->id(),'ip_address'=>request()->ip(),
                    'activity'=>'Bulk result import: '.$data['programme'].' '.$data['stdLevel'].' '.$data['semester'].' cohort '.$data['acad_session'].' curriculum '.$data['curriculum_session'].' ('.count($records).' students)',
                    'activity_date'=>now(),
                ]);
            });
            return back()->with('success', count($records).' students imported successfully. The bulk sheet is now locked for this selection.');
        } finally {
            $workbook->disconnectWorksheets();
        }
    }

}
