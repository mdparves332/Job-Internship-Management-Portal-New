<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Company;
use App\Models\Student;
use App\Models\JobApplication;
use App\Models\VivaInvitation;
use App\Models\VivaQuestion;
use App\Models\VivaInvitationQuestion;
use Carbon\Carbon;

class VivaController extends Controller
{
    // ==========================================
    // COMPANY: CHECK LOGIN
    // ==========================================

    private function getCompany()
    {
        if (!session()->has('company_id')) {
            return null;
        }

        return Company::find(session('company_id'));
    }

    // ==========================================
    // STUDENT: CHECK LOGIN
    // ==========================================

    private function getStudent()
    {
        if (!session()->has('student_id')) {
            return null;
        }

        return Student::find(session('student_id'));
    }

    // ==========================================
    // COMPANY: CREATE VIVA INVITATION PAGE
    // ==========================================

    public function createInvitation($applicationId)
    {
        $company = $this->getCompany();

        if (!$company) {
            return redirect()->route('company.login');
        }

        $application = JobApplication::with(['student', 'job'])
            ->whereHas('job', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->findOrFail($applicationId);

        if ($application->status !== 'Shortlisted') {
            return redirect()->route('company.applications')
                ->with('error', 'Only shortlisted applicants can receive Viva invitations.');
        }

        $invitation = VivaInvitation::where(
            'job_application_id',
            $application->id
        )->first();

        if ($invitation && $invitation->submitted_at) {
            return redirect()->route('company.applications')
                ->with('error', 'This Viva has already been submitted.');
        }

        return view('company.viva.create', compact(
            'application',
            'invitation'
        ));
    }

    // ==========================================
    // COMPANY: STORE VIVA INVITATION
    // ==========================================

    public function storeInvitation(Request $request, $applicationId)
    {
        $company = $this->getCompany();

        if (!$company) {
            return redirect()->route('company.login');
        }

        $application = JobApplication::whereHas('job', function ($query) use ($company) {
            $query->where('company_id', $company->id);
        })->findOrFail($applicationId);

        if ($application->status !== 'Shortlisted') {
            return back()->with('error', 'Only shortlisted applicants can receive Viva invitations.');
        }

        $existingInvitation = VivaInvitation::where(
            'job_application_id',
            $application->id
        )->first();

        if ($existingInvitation && $existingInvitation->started_at) {
            return back()->with('error', 'A started Viva cannot be rescheduled.');
        }

        $request->validate([
            'viva_type' => 'required|in:Offline,Online',
            'viva_date' => 'required|date|after_or_equal:today',
            'viva_time' => 'required',
            'location' => 'nullable|required_if:viva_type,Offline|string|max:2000',
            'instructions' => 'nullable|string|max:5000',
        ]);

        // Check question bank for Online Viva
        if ($request->viva_type === 'Online') {
            $questionCount = VivaQuestion::where('is_active', true)->count();

            if ($questionCount < 10) {
                return back()->withInput()
                    ->with('error', 'At least 10 active Viva questions are required.');
            }
        }

        DB::transaction(function () use (
            $request,
            $application
        ) {
            $invitation = VivaInvitation::updateOrCreate(
                [
                    'job_application_id' => $application->id,
                ],
                [
                    'viva_type' => $request->viva_type,
                    'viva_date' => $request->viva_date,
                    'viva_time' => $request->viva_time,
                    'location' => $request->viva_type === 'Offline'
                        ? $request->location
                        : null,
                    'instructions' => $request->instructions,
                    'duration_minutes' => 15,
                    'total_questions' => 10,
                    'started_at' => null,
                    'deadline_at' => null,
                    'submitted_at' => null,
                    'status' => 'Scheduled',
                ]
            );

            // Remove previous question assignments
            $invitation->questions()->delete();

            // Assign 10 different random questions
            if ($request->viva_type === 'Online') {
                $questions = $this->getUniqueQuestions(
                    $application->job_id,
                    $invitation->id
                );

                foreach ($questions as $index => $question) {
                    VivaInvitationQuestion::create([
                        'viva_invitation_id' => $invitation->id,
                        'viva_question_id' => $question->id,
                        'question_order' => $index + 1,
                    ]);
                }
            }
        });

        return redirect()->route('company.applications')
            ->with('success', 'Viva invitation sent successfully!');
    }

    // ==========================================
    // GET 10 RANDOM QUESTIONS
    // AVOID SAME SET FOR SAME JOB
    // ==========================================

    private function getUniqueQuestions($jobId, $currentInvitationId)
    {
        $previousInvitations = VivaInvitation::with('questions')
            ->where('id', '!=', $currentInvitationId)
            ->whereHas('jobApplication', function ($query) use ($jobId) {
                $query->where('job_id', $jobId);
            })
            ->where('viva_type', 'Online')
            ->get();

        $previousSets = [];

        foreach ($previousInvitations as $invitation) {
            $ids = $invitation->questions
                ->pluck('viva_question_id')
                ->sort()
                ->values()
                ->all();

            if (count($ids) === 10) {
                $previousSets[] = $ids;
            }
        }

        // Try different random sets
        for ($attempt = 0; $attempt < 100; $attempt++) {
            $questions = VivaQuestion::where('is_active', true)
                ->inRandomOrder()
                ->limit(10)
                ->get();

            if ($questions->count() < 10) {
                break;
            }

            $newIds = $questions->pluck('id')
                ->sort()
                ->values()
                ->all();

            if (!in_array($newIds, $previousSets, true)) {
                return $questions;
            }
        }

        // Fallback if all sets have already been used
        return VivaQuestion::where('is_active', true)
            ->inRandomOrder()
            ->limit(10)
            ->get();
    }

    // ==========================================
    // STUDENT: VIVA INVITATION LIST
    // ==========================================

    public function studentIndex()
    {
        $student = $this->getStudent();

        if (!$student) {
            return redirect()->route('student.login');
        }

        $invitations = VivaInvitation::with([
            'jobApplication.job',
            'jobApplication.job.company',
        ])
            ->whereHas('jobApplication', function ($query) use ($student) {
                $query->where('student_id', $student->id);
            })
            ->latest()
            ->get();

        return view('student.vivas.index', compact('invitations'));
    }

    // ==========================================
    // STUDENT: VIEW VIVA INVITATION
    // ==========================================

    public function studentShow($invitationId)
    {
        $student = $this->getStudent();

        if (!$student) {
            return redirect()->route('student.login');
        }

        $invitation = VivaInvitation::with([
            'jobApplication.job',
            'questions.vivaQuestion',
        ])
            ->whereHas('jobApplication', function ($query) use ($student) {
                $query->where('student_id', $student->id);
            })
            ->findOrFail($invitationId);

        return view('student.vivas.show', compact('invitation'));
    }

    // ==========================================
    // STUDENT: START ONLINE VIVA
    // TIMER STARTS AT COMPANY SCHEDULED TIME
    // ==========================================

    public function startOnline($invitationId)
    {
        $student = $this->getStudent();

        if (!$student) {
            return redirect()->route('student.login');
        }

        $invitation = VivaInvitation::whereHas(
            'jobApplication',
            function ($query) use ($student) {
                $query->where('student_id', $student->id);
            }
        )->findOrFail($invitationId);

        if ($invitation->viva_type !== 'Online') {
            return back()->with('error', 'This is not an Online Viva.');
        }

        if ($invitation->submitted_at) {
            return back()->with('error', 'You have already submitted this Viva.');
        }

        // Company scheduled date and time
        $scheduledTime = Carbon::parse(
            $invitation->viva_date->format('Y-m-d') . ' ' . $invitation->viva_time
        );

        // Deadline = scheduled time + 15 minutes
        $deadline = $scheduledTime->copy()->addMinutes(
            $invitation->duration_minutes
        );

        // Cannot start before scheduled time
        if (now()->lt($scheduledTime)) {
            return back()->with('error', 'Your Viva has not started yet.');
        }

        // Cannot start after the scheduled 15 minutes
        if (now()->greaterThanOrEqualTo($deadline)) {
            $invitation->update([
                'status' => 'Expired',
            ]);

            return redirect()->route('student.vivas')
                ->with('error', 'Viva time is over. You cannot start this Viva now.');
        }

        // If already started, open existing Viva
        if ($invitation->started_at) {
            return redirect()->route('student.vivas.show', $invitation->id);
        }

        if ($invitation->questions()->count() !== 10) {
            return back()->with('error', 'The Viva question assignment is incomplete.');
        }

        // Timer is anchored to Company scheduled time
        $invitation->started_at = $scheduledTime;
        $invitation->deadline_at = $deadline;
        $invitation->status = 'In Progress';
        $invitation->save();

        return redirect()->route('student.vivas.show', $invitation->id);
    }

    // ==========================================
    // STUDENT: SUBMIT ONLINE VIVA
    // ==========================================

    public function submitOnline(Request $request, $invitationId)
    {
        $student = $this->getStudent();

        if (!$student) {
            return redirect()->route('student.login');
        }

        $invitation = VivaInvitation::whereHas(
            'jobApplication',
            function ($query) use ($student) {
                $query->where('student_id', $student->id);
            }
        )->findOrFail($invitationId);

        if ($invitation->viva_type !== 'Online') {
            return back()->with('error', 'Invalid Viva type.');
        }

        if (!$invitation->started_at || !$invitation->deadline_at) {
            return back()->with('error', 'Please start your Viva first.');
        }

        if ($invitation->submitted_at) {
            return back()->with('error', 'Your Viva has already been submitted.');
        }

        // Server-side deadline validation
        if (now()->greaterThanOrEqualTo($invitation->deadline_at)) {
            $invitation->update([
                'status' => 'Expired',
            ]);

            return redirect()->route('student.vivas')
                ->with('error', 'Time is over. Late submission is not allowed.');
        }

        $request->validate([
            'answers' => 'required|array|size:10',
            'answers.*' => 'required|string|max:5000',
        ]);

        $assignedQuestions = $invitation->questions()
            ->pluck('id')
            ->toArray();

        $submittedIds = array_map('intval', array_keys($request->answers));

        sort($assignedQuestions);
        sort($submittedIds);

        if ($assignedQuestions !== $submittedIds) {
            return back()->with('error', 'Invalid question submission.');
        }

        try {
            DB::transaction(function () use ($invitation, $request) {
                $lockedInvitation = VivaInvitation::whereKey($invitation->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Check deadline again inside transaction
                if (
                    $lockedInvitation->submitted_at ||
                    !$lockedInvitation->deadline_at ||
                    now()->greaterThanOrEqualTo($lockedInvitation->deadline_at)
                ) {
                    throw new \RuntimeException(
                        'Viva submission deadline has passed.'
                    );
                }

                foreach ($request->answers as $questionId => $answer) {
                    VivaInvitationQuestion::where('id', $questionId)
                        ->where('viva_invitation_id', $lockedInvitation->id)
                        ->update([
                            'answer' => $answer,
                            'answered_at' => now(),
                        ]);
                }

                $lockedInvitation->update([
                    'submitted_at' => now(),
                    'status' => 'Submitted',
                ]);
            });
        } catch (\RuntimeException $e) {
            $invitation->refresh();

            if (!$invitation->submitted_at) {
                $invitation->update([
                    'status' => 'Expired',
                ]);
            }

            return redirect()->route('student.vivas')
                ->with('error', 'Time is over. Late submission is not allowed.');
        }

        return redirect()->route('student.vivas')
            ->with('success', 'Your Viva answers have been submitted successfully!');
    }

    // ==========================================
    // COMPANY: VIEW STUDENT VIVA RESULTS
    // ==========================================

    public function companyResults($invitationId)
    {
        $company = $this->getCompany();

        if (!$company) {
            return redirect()->route('company.login');
        }

        $invitation = VivaInvitation::with([
            'jobApplication.student',
            'jobApplication.job',
            'questions.vivaQuestion',
        ])
            ->whereHas('jobApplication.job', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->findOrFail($invitationId);

        return view('company.viva.results', compact('invitation'));
    }
}
