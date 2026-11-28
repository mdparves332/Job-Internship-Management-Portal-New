<?php
namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Company;
use App\Models\Admin;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // ==========================================
    // ADMIN DASHBOARD
    // ==========================================

    public function dashboard()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $admin = Admin::find(session('admin_id'));

        if (!$admin) {
            session()->forget('admin_id');
            return redirect()->route('admin.login');
        }

        $totalStudents = Student::count();
        $totalCompanies = Company::count();
        $totalJobs = Job::count();
        $pendingJobs = Job::where('status', 'Pending')->count();

        $totalApplications = JobApplication::count();
        $pendingApplications = JobApplication::where('status', 'Pending')->count();

        return view('admin.dashboard', compact(
            'admin',
            'totalStudents',
            'totalCompanies',
            'totalJobs',
            'pendingJobs',
            'totalApplications',
            'pendingApplications'
        ));
    }

    // ==========================================
    // UPDATE ADMIN INFORMATION
    // ==========================================

    public function updateInformation(Request $request)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $admin = Admin::findOrFail(session('admin_id'));

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admins', 'email')->ignore($admin->id),
            ],

            'current_password' => 'required_with:new_password|nullable|string',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($request->filled('new_password')) {

            if (
                !$request->filled('current_password') ||
                !Hash::check($request->current_password, $admin->password)
            ) {
                return back()
                    ->withErrors([
                        'current_password' => 'Current password is incorrect.'
                    ])
                    ->withInput();
            }
        }

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];

        if ($request->filled('new_password')) {
            $admin->password = Hash::make($request->new_password);
        }

        $admin->save();

        return back()->with(
            'success',
            'Admin information updated successfully!'
        );
    }

    // ==========================================
    // VIEW ALL APPLICATIONS
    // ==========================================

    public function applications()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $applications = JobApplication::with(['student', 'job'])
            ->latest()
            ->get();

        return view('admin.applications', compact('applications'));
    }

    // ==========================================
    // ADMIN CAN ONLY VIEW STUDENT CV
    // CV STORED IN SUPABASE PRIVATE STORAGE
    // ==========================================

    public function viewCv($id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $application = JobApplication::with('student')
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
    // UPDATE APPLICATION STATUS
    // ==========================================

    public function updateApplicationStatus($id, $status)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        if (!in_array($status, ['Pending', 'Approved', 'Rejected'])) {
            abort(400, 'Invalid application status.');
        }

        $application = JobApplication::findOrFail($id);

        $application->update([
            'status' => $status
        ]);

        return back()->with(
            'success',
            'Application status updated!'
        );
    }

    // ==========================================
    // VIEW ALL STUDENTS
    // ==========================================

    public function students()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $students = Student::latest()->get();

        return view('admin.students', compact('students'));
    }

    // ==========================================
    // DELETE STUDENT
    // ==========================================

    public function destroyStudent($id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $student = Student::findOrFail($id);

        $student->delete();

        return redirect()
            ->route('admin.students')
            ->with('success', 'Student deleted successfully!');
    }

    // ==========================================
    // VIEW ALL COMPLAINTS
    // ==========================================

    public function complaints()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $complaints = Complaint::latest()->get();

        return view('admin.complaints', compact('complaints'));
    }

    // ==========================================
    // UPDATE COMPLAINT STATUS AND ADMIN RESPONSE
    // ==========================================

    public function updateComplaint(Request $request, $id)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'status' => 'required|in:Pending,Under Review,Resolved,Rejected',
            'admin_response' => 'nullable|string|max:5000',
        ]);

        $complaint = Complaint::findOrFail($id);

        $complaint->update([
            'status' => $validated['status'],
            'admin_response' => $validated['admin_response'] ?? null,
        ]);

        return redirect()
            ->route('admin.complaints')
            ->with('success', 'Complaint updated successfully!');
    }
}
