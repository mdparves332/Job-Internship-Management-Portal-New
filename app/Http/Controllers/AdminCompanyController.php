<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Company;
class AdminCompanyController extends Controller
{
    // Check Admin Login
    private function checkAdmin()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return null;
    }

    // Show All Companies
    public function index()
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $companies = Company::latest()->get();

        return view('admin.companies', compact('companies'));
    }

    // Show Company Details
    public function show($id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $company = Company::findOrFail($id);

        return view('admin.company-details', compact('company'));
    }

    // Approve or Reject Company
    public function updateStatus(Request $request, $id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);

        $company = Company::findOrFail($id);

        $company->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.companies')
            ->with('success', 'Company status updated successfully!');
    }

    // Delete Company
    public function destroy($id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $company = Company::findOrFail($id);

        $company->delete();

        return redirect()
            ->route('admin.companies')
            ->with('success', 'Company deleted successfully!');
    }
}
