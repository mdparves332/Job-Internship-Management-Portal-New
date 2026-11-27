<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\Company;
use App\Models\Student;

class ComplaintController extends Controller
{
    // ==========================================
    // STUDENT COMPLAINT MANAGEMENT
    // ==========================================

    // Show Student Complaint Form
    public function create()
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $companies = Company::orderBy('company_name')->get();

        return view('student.complaints.create', compact('companies'));
    }

    // Store Student Complaint
    public function store(Request $request)
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',

            'category' => 'required|in:Fake Job,Harassment,Unprofessional Behavior,Payment Issue,Misleading Information,Other',

            'description' => 'required|string|min:10|max:5000',
        ]);

        $student = Student::findOrFail(session('student_id'));

        $company = Company::findOrFail($validated['company_id']);

        Complaint::create([
            'reporter_type' => 'Student',
            'reporter_id' => $student->id,
            'reporter_name' => $student->name,

            'accused_type' => 'Company',
            'accused_id' => $company->id,
            'accused_name' => $company->company_name,

            'category' => $validated['category'],
            'description' => $validated['description'],

            'status' => 'Pending',
            'admin_response' => null,
        ]);

        return redirect()
            ->route('student.complaints.index')
            ->with('success', 'Your complaint has been submitted successfully.');
    }

    // Show Student's Submitted Complaints
    public function index()
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $complaints = Complaint::where('reporter_type', 'Student')
            ->where('reporter_id', session('student_id'))
            ->latest()
            ->get();

        return view('student.complaints.index', compact('complaints'));
    }


    // ==========================================
    // COMPANY COMPLAINT MANAGEMENT
    // ==========================================

    // Show Company Complaint Form
    public function companyCreate()
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login');
        }

        $students = Student::orderBy('name')->get();

        return view('company.complaints.create', compact('students'));
    }

    // Store Company Complaint Against Student
    public function companyStore(Request $request)
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login');
        }

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',

            'category' => 'required|in:Fake Job,Harassment,Unprofessional Behavior,Payment Issue,Misleading Information,Other',

            'description' => 'required|string|min:10|max:5000',
        ]);

        $company = Company::findOrFail(session('company_id'));

        $student = Student::findOrFail($validated['student_id']);

        Complaint::create([
            'reporter_type' => 'Company',
            'reporter_id' => $company->id,
            'reporter_name' => $company->company_name,

            'accused_type' => 'Student',
            'accused_id' => $student->id,
            'accused_name' => $student->name,

            'category' => $validated['category'],
            'description' => $validated['description'],

            'status' => 'Pending',
            'admin_response' => null,
        ]);

        return redirect()
            ->route('company.complaints.index')
            ->with('success', 'Your complaint has been submitted successfully.');
    }

    // Show Company's Submitted Complaints
    public function companyIndex()
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login');
        }

        $complaints = Complaint::where('reporter_type', 'Company')
            ->where('reporter_id', session('company_id'))
            ->latest()
            ->get();

        return view('company.complaints.index', compact('complaints'));
    }
}
