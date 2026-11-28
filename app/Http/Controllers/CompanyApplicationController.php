<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\Message;
use Illuminate\Support\Facades\Storage;

class CompanyApplicationController extends Controller
{
    private function getCompany()
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login');
        }

        return Company::findOrFail(session('company_id'));
    }

    // ==========================================
    // SEND AUTOMATIC MESSAGE TO STUDENT
    // ==========================================

    private function sendAutomaticMessage($application, $company, $status)
    {
        $student = $application->student;
        $job = $application->job;

        if (!$student || !$job) {
            return;
        }

        $messages = [
            'Shortlisted' =>
                'Congratulations! You have been shortlisted for this position.',

            'Rejected' =>
                'Thank you for your application. Unfortunately, you have not been selected for this position.',

            'Hired' =>
                'Congratulations on Your Selection! We are pleased to inform you that you have been selected for this position at our company. We warmly welcome you to our team. You are requested to join our company on the 1st of next month. We look forward to working with you and wish you great success in your new role.',
        ];

        if (!isset($messages[$status])) {
            return;
        }

        $messageText = "Job Position: {$job->job_title}\n\n" . $messages[$status];

        Message::create([
            'job_application_id' => $application->id,
            'student_id' => $student->id,
            'company_id' => $company->id,
            'sender_type' => 'Company',
            'sender_id' => $company->id,
            'message' => $messageText,
            'is_read' => false,
        ]);
    }

    // ==========================================
    // VIEW APPLICATIONS FOR COMPANY'S OWN JOBS
    // ==========================================

    public function index()
    {
        $company = $this->getCompany();

        if ($company instanceof \Illuminate\Http\RedirectResponse) {
            return $company;
        }

        $applications = JobApplication::with([
            'student',
            'job',
            'vivaInvitation'
        ])
            ->whereHas('job', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->latest()
            ->get();

        return view('company.applications', compact('applications'));
    }

    // ==========================================
    // VIEW APPLICANT CV FROM SUPABASE
    // ==========================================

    public function viewCv($id)
    {
        $company = $this->getCompany();

        if ($company instanceof \Illuminate\Http\RedirectResponse) {
            return $company;
        }

        // Only applications for this company's jobs
        $application = JobApplication::with('student')
            ->whereHas('job', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->findOrFail($id);

        $student = $application->student;

        if (!$student || !$student->cv) {
            abort(404, 'CV not found.');
        }

        $disk = Storage::disk('s3');

        if (!$disk->exists($student->cv)) {
            abort(404, 'CV file not found in storage.');
        }

        $stream = $disk->readStream($student->cv);

        if ($stream === false) {
            abort(404, 'Unable to read CV file.');
        }

        return response()->stream(function () use ($stream) {
            fpassthru($stream);

            if (is_resource($stream)) {
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Student-CV.pdf"',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    // ==========================================
    // DOWNLOAD APPLICANT CV FROM SUPABASE
    // ==========================================

    public function downloadCv($id)
    {
        $company = $this->getCompany();

        if ($company instanceof \Illuminate\Http\RedirectResponse) {
            return $company;
        }

        // Only applications for this company's jobs
        $application = JobApplication::with('student')
            ->whereHas('job', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->findOrFail($id);

        $student = $application->student;

        if (!$student || !$student->cv) {
            abort(404, 'CV not found.');
        }

        $disk = Storage::disk('s3');

        if (!$disk->exists($student->cv)) {
            abort(404, 'CV file not found in storage.');
        }

        return $disk->download(
            $student->cv,
            'Student-CV.pdf',
            [
                'Content-Type' => 'application/pdf',
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    // ==========================================
    // UPDATE APPLICATION STATUS
    // ==========================================

    public function updateStatus(Request $request, $id)
    {
        $company = $this->getCompany();

        if ($company instanceof \Illuminate\Http\RedirectResponse) {
            return $company;
        }

        $request->validate([
            'status' => 'required|in:Pending,Shortlisted,Rejected,Hired',
        ]);

        $application = JobApplication::with([
            'student',
            'job'
        ])
            ->whereHas('job', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->findOrFail($id);

        $oldStatus = $application->status;
        $newStatus = $request->status;

        if ($oldStatus !== $newStatus) {
            $application->update([
                'status' => $newStatus,
            ]);

            $this->sendAutomaticMessage(
                $application,
                $company,
                $newStatus
            );
        }

        return redirect()
            ->route('company.applications')
            ->with('success', 'Application status updated successfully!');
    }
}
