<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Job;
class AdminJobController extends Controller
{
    private function checkAdmin()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return null;
    }

    // View all jobs
    public function index()
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $jobs = Job::with('company')->latest()->get();

        return view('admin.jobs', compact('jobs'));
    }

    // Approve or Reject Job
    public function updateStatus(Request $request, $id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $request->validate([
            'status' => 'required|in:Active,Rejected',
        ]);

        $job = Job::findOrFail($id);

        $job->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.jobs')
            ->with('success', 'Job status updated successfully!');
    }

    // Delete Job
    public function destroy($id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $job = Job::findOrFail($id);
        $job->delete();

        return redirect()
            ->route('admin.jobs')
            ->with('success', 'Job deleted successfully!');
    }
}
