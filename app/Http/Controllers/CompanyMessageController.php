<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Message;

class CompanyMessageController extends Controller
{
    // ==========================================
    // SHOW STUDENTS - LATEST MESSAGE FIRST
    // ==========================================

    public function index(Request $request, $studentId = null)
    {
        if (!session()->has('company_id')) {
            return redirect('/company/login');
        }

        $companyId = session('company_id');

        // Get students who have messaged this company
        $studentIds = Message::where('company_id', $companyId)
            ->where('sender_type', 'Student')
            ->distinct()
            ->pluck('student_id');

        // Sort students by latest conversation activity
        $students = Student::select('students.*')
            ->whereIn('students.id', $studentIds)
            ->selectSub(
                Message::select('created_at')
                    ->whereColumn('messages.student_id', 'students.id')
                    ->where('messages.company_id', $companyId)
                    ->latest('created_at')
                    ->limit(1),
                'latest_message_at'
            )
            // Latest conversation first
            ->orderByDesc('latest_message_at')
            ->orderBy('name')
            ->get();

        $selectedStudent = null;
        $messages = collect();

        if ($studentId) {

            // Verify conversation belongs to this company
            $hasConversation = Message::where('company_id', $companyId)
                ->where('student_id', $studentId)
                ->exists();

            if (!$hasConversation) {
                abort(404);
            }

            $selectedStudent = Student::findOrFail($studentId);

            // Get conversation history
            $messages = Message::where('company_id', $companyId)
                ->where('student_id', $studentId)
                ->orderBy('created_at', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            // Mark Student messages as read
            Message::where('company_id', $companyId)
                ->where('student_id', $studentId)
                ->where('sender_type', 'Student')
                ->where('is_read', false)
                ->update([
                    'is_read' => true
                ]);
        }

        return view('company.messages', compact(
            'students',
            'selectedStudent',
            'messages'
        ));
    }

    // ==========================================
    // COMPANY REPLY TO STUDENT
    // ==========================================

    public function store(Request $request, $studentId)
    {
        if (!session()->has('company_id')) {
            return redirect('/company/login');
        }

        $companyId = session('company_id');

        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        // Verify Student has a conversation with this company
        $hasConversation = Message::where('company_id', $companyId)
            ->where('student_id', $studentId)
            ->exists();

        if (!$hasConversation) {
            abort(404);
        }

        // Save Company Reply
        Message::create([
            'job_application_id' => null,
            'student_id' => $studentId,
            'company_id' => $companyId,
            'sender_type' => 'Company',
            'sender_id' => $companyId,
            'message' => $request->message,
            'is_read' => false,
        ]);

        // Redirect to same conversation
        return redirect()
            ->route('company.messages', [
                'studentId' => $studentId
            ])
            ->with('success', 'Reply sent successfully!');
    }
}
