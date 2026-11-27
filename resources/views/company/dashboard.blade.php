<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('company.dashboard') }}">
            Company Dashboard
        </a>

        <form action="{{ route('company.logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container py-4">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Company Information --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3>Welcome, {{ $company->company_name }}</h3>

            <p class="text-muted mb-0">
                Manage your company jobs and applications from here.
            </p>
        </div>
    </div>

    {{-- Dashboard Statistics --}}
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5>My Published Jobs</h5>
                    <h2 class="text-primary">{{ $jobs->count() }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5>Total Applications</h5>
                    <h2 class="text-success">
                        {{ \App\Models\JobApplication::whereHas('job', function ($query) use ($company) {
                            $query->where('company_id', $company->id);
                        })->count() }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5>Company Name</h5>
                    <h4>{{ $company->company_name }}</h4>
                </div>
            </div>
        </div>

    </div>

    {{-- Main Dashboard Buttons --}}
    <div class="mb-4 d-flex flex-wrap gap-2">

        <a href="{{ route('company.profile') }}" class="btn btn-info">
            Company Information
        </a>

        <a href="{{ route('jobs.create') }}" class="btn btn-success">
            + Post a New Job
        </a>

        <a href="{{ route('jobs.index') }}" class="btn btn-primary">
            Public Job Listing
        </a>

        <a href="{{ route('company.applications') }}" class="btn btn-dark">
            View Applications
        </a>

        <a href="{{ route('company.messages') }}" class="btn btn-warning">
            Messages
        </a>

        <a href="{{ route('company.recovery-pin.edit') }}" class="btn btn-secondary">
            Manage Recovery PIN
        </a>

    </div>

    {{-- Complaint Management Cards --}}
    <div class="row mb-4">

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm h-100 border-danger">
                <div class="card-body">
                    <h5 class="text-danger">Report a Student</h5>

                    <p class="text-muted">
                        Submit a complaint about a student's behavior or misconduct.
                    </p>

                    <a href="{{ route('company.complaints.create') }}"
                       class="btn btn-danger">
                        Submit Complaint
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm h-100 border-primary">
                <div class="card-body">
                    <h5 class="text-primary">My Complaints</h5>

                    <p class="text-muted">
                        View your submitted complaints, status and Admin responses.
                    </p>

                    <a href="{{ route('company.complaints.index') }}"
                       class="btn btn-primary">
                        View Complaint History
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Admin Messages Card --}}
    <div class="row mb-4">

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm h-100 border-primary">
                <div class="card-body">
                    <h5 class="text-primary">Admin Messages & Warnings</h5>

                    <p class="text-muted">
                        View important messages and warnings sent by the Admin.
                    </p>

                    <a href="{{ route('company.admin-messages') }}"
                       class="btn btn-primary">
                        View Admin Messages
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- My Posted Jobs --}}
    <div class="card shadow-sm">

        <div class="card-header bg-white">
            <h4 class="mb-0">My Posted Jobs</h4>
        </div>

        <div class="card-body">

            @if($jobs->count() > 0)

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-primary">
                            <tr>
                                <th>SL</th>
                                <th>Job Title</th>
                                <th>Job Type</th>
                                <th>Location</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($jobs as $index => $job)

                                <tr>

                                    <td>{{ $index + 1 }}</td>

                                    <td>{{ $job->job_title }}</td>

                                    <td>{{ $job->job_type }}</td>

                                    <td>
                                        {{ $job->location ?? 'Not specified' }}
                                    </td>

                                    <td>
                                        {{ $job->deadline ?? 'Not specified' }}
                                    </td>

                                    <td>
                                        @if($job->status == 'Active')
                                            <span class="badge bg-success">
                                                {{ $job->status }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ $job->status }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Edit and Delete Buttons --}}
                                    <td>

                                        <a href="{{ route('company.jobs.edit', $job->id) }}"
                                           class="btn btn-warning btn-sm mb-1">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('company.jobs.destroy', $job->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this job?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-danger btn-sm mb-1">
                                                Delete
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="alert alert-info mb-0">
                    You have not posted any jobs yet.
                </div>

            @endif

        </div>

    </div>

</div>

</body>
</html>
