<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Message;

class StudentMessageController extends Controller
{
    // ==========================================
    // SHOW COMPANIES - LATEST MESSAGE FIRST
    // ==========================================

    public function index(Request $request, $companyId = null)
    {
        if (!session()->has('student_id')) {
            return redirect('/student/login');
        }

        $studentId = session('student_id');

        // Companies with latest conversation time
        $companies = Company::select('companies.*')
            ->selectSub(
                Message::select('created_at')
                    ->whereColumn('messages.company_id', 'companies.id')
                    ->where('messages.student_id', $studentId)
                    ->latest('created_at')
                    ->limit(1),
                'latest_message_at'
            )
            // Companies with conversations first
            ->orderByRaw('latest_message_at IS NULL ASC')
            // Latest conversation at the top
            ->orderByDesc('latest_message_at')
            // Remaining companies alphabetically
            ->orderBy('company_name')
            ->get();

        $selectedCompany = null;
        $messages = collect();

        if ($companyId) {

            $selectedCompany = Company::findOrFail($companyId);

            // Get conversation history
            $messages = Message::where('student_id', $studentId)
                ->where('company_id', $companyId)
                ->orderBy('created_at', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            // Mark Company messages as read
            Message::where('student_id', $studentId)
                ->where('company_id', $companyId)
                ->where('sender_type', 'Company')
                ->where('is_read', false)
                ->update([
                    'is_read' => true
                ]);
        }

        return view('student.messages', compact(
            'companies',
            'selectedCompany',
            'messages'
        ));
    }

    // ==========================================
    // STUDENT SEND MESSAGE TO COMPANY
    // ==========================================

    public function store(Request $request, $companyId)
    {
        if (!session()->has('student_id')) {
            return redirect('/student/login');
        }

        $studentId = session('student_id');

        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $company = Company::findOrFail($companyId);

        // Save Student Message
        Message::create([
            'job_application_id' => null,
            'student_id' => $studentId,
            'company_id' => $company->id,
            'sender_type' => 'Student',
            'sender_id' => $studentId,
            'message' => $request->message,
            'is_read' => false,
        ]);

        // Automatic Default Company Reply
        Message::create([
            'job_application_id' => null,
            'student_id' => $studentId,
            'company_id' => $company->id,
            'sender_type' => 'Company',
            'sender_id' => $company->id,
            'message' => 'Hello! Thank you for contacting us. We have received your message. Our team will get back to you as soon as possible. Have a great day!',
            'is_read' => false,
        ]);

        // Redirect to the same conversation
        return redirect()
            ->route('student.messages', [
                'companyId' => $company->id
            ])
            ->with('success', 'Message sent successfully!');
    }
}
