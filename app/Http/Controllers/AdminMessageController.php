<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\AdminMessage;
use App\Models\Student;
use App\Models\Company;

class AdminMessageController extends Controller
{
    // ==========================================
    // ADMIN: SHOW MESSAGE MANAGEMENT PAGE
    // ==========================================

    public function index()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $students = Student::orderBy('name')->get();

        $companies = Company::orderBy('company_name')->get();

        $messages = AdminMessage::latest()->get();

        return view('admin.messages', compact(
            'students',
            'companies',
            'messages'
        ));
    }


    // ==========================================
    // ADMIN: SEND MESSAGE OR WARNING
    // ==========================================

    public function store(Request $request)
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'recipient_type' => 'required|in:Student,Company',

            'recipient_id' => 'required|integer',

            'message_type' => 'required|in:Message,Warning',

            'subject' => 'required|string|max:255',

            'message' => 'required|string|min:5|max:5000',
        ]);

        // Find Recipient
        if ($validated['recipient_type'] == 'Student') {

            $recipient = Student::find($validated['recipient_id']);

            if (!$recipient) {
                return back()
                    ->withErrors([
                        'recipient_id' => 'Selected student not found.'
                    ])
                    ->withInput();
            }

            $recipientName = $recipient->name;

        } else {

            $recipient = Company::find($validated['recipient_id']);

            if (!$recipient) {
                return back()
                    ->withErrors([
                        'recipient_id' => 'Selected company not found.'
                    ])
                    ->withInput();
            }

            $recipientName = $recipient->company_name;
        }

        // Save Admin Message
        AdminMessage::create([
            'recipient_type' => $validated['recipient_type'],
            'recipient_id' => $recipient->id,
            'recipient_name' => $recipientName,

            'message_type' => $validated['message_type'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],

            'is_read' => false,
        ]);

        return redirect()
            ->route('admin.messages')
            ->with('success', 'Message sent successfully!');
    }


    // ==========================================
    // STUDENT: VIEW ADMIN MESSAGES
    // ==========================================

    public function studentIndex()
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $studentId = session('student_id');

        // Mark messages as read
        AdminMessage::where('recipient_type', 'Student')
            ->where('recipient_id', $studentId)
            ->where('is_read', false)
            ->update([
                'is_read' => true
            ]);

        // Get Student Messages
        $messages = AdminMessage::where('recipient_type', 'Student')
            ->where('recipient_id', $studentId)
            ->latest()
            ->get();

        return view('student.admin-messages', compact('messages'));
    }


    // ==========================================
    // COMPANY: VIEW ADMIN MESSAGES
    // ==========================================

    public function companyIndex()
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login');
        }

        $companyId = session('company_id');

        // Mark messages as read
        AdminMessage::where('recipient_type', 'Company')
            ->where('recipient_id', $companyId)
            ->where('is_read', false)
            ->update([
                'is_read' => true
            ]);

        // Get Company Messages
        $messages = AdminMessage::where('recipient_type', 'Company')
            ->where('recipient_id', $companyId)
            ->latest()
            ->get();

        return view('company.admin-messages', compact('messages'));
    }
}
