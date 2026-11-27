<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Company;
class CompanyJobController extends Controller
{
    // Check logged-in company
    private function getCompany()
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login');
        }

        return Company::findOrFail(session('company_id'));
    }

    // Edit Job
    public function edit($id)
    {
        $company = $this->getCompany();

        if ($company instanceof \Illuminate\Http\RedirectResponse) {
            return $company;
        }

        // Only own company's job can be edited
        $job = $company->jobs()->findOrFail($id);

        return view('company.jobs.edit', compact('job'));
    }

    // Update Job
    public function update(Request $request, $id)
    {
        $company = $this->getCompany();

        if ($company instanceof \Illuminate\Http\RedirectResponse) {
            return $company;
        }

        // Only own company's job can be updated
        $job = $company->jobs()->findOrFail($id);

        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'job_type' => 'required|in:Full-time,Part-time,Internship',
            'salary' => 'nullable|string|max:100',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'deadline' => 'nullable|date|after_or_equal:today',
        ]);

        $validated['company_name'] = $company->company_name;

        $job->update($validated);

        return redirect()
            ->route('company.dashboard')
            ->with('success', 'Job updated successfully!');
    }

    // Delete Job
    public function destroy($id)
    {
        $company = $this->getCompany();

        if ($company instanceof \Illuminate\Http\RedirectResponse) {
            return $company;
        }

        // Only own company's job can be deleted
        $job = $company->jobs()->findOrFail($id);

        $job->delete();

        return redirect()
            ->route('company.dashboard')
            ->with('success', 'Job deleted successfully!');
    }
}