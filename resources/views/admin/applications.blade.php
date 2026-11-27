<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Applications</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand">
            JobPortal Admin
        </a>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm">
            Dashboard
        </a>
    </div>
</nav>

<div class="container mt-4">

    <h2 class="mb-4">Manage Job Applications</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="alert alert-info">
        Admin can only view application details and student CV.
        Application status is managed by the company.
    </div>

    <div class="card shadow">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Cover Letter</th>
                            <th>CV</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($applications as $application)

                            <tr>
                                <td>{{ $application->id }}</td>

                                <td>
                                    {{ $application->student->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $application->job->job_title ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $application->job->company_name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $application->cover_letter ?? 'No cover letter' }}
                                </td>

                                {{-- Admin CV View Only --}}
                                <td>
                                    @if($application->student && $application->student->cv)

                                        <a href="{{ route('admin.applications.viewCv', $application->id) }}"
                                           target="_blank"
                                           class="btn btn-primary btn-sm">
                                            View CV
                                        </a>

                                    @else

                                        <span class="badge bg-warning text-dark">
                                            CV Not Uploaded
                                        </span>

                                    @endif
                                </td>

                                <td>
                                    {{ $application->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    @if($application->status == 'Approved')

                                        <span class="badge bg-success">
                                            Approved
                                        </span>

                                    @elseif($application->status == 'Rejected')

                                        <span class="badge bg-danger">
                                            Rejected
                                        </span>

                                    @elseif($application->status == 'Shortlisted')

                                        <span class="badge bg-primary">
                                            Shortlisted
                                        </span>

                                    @elseif($application->status == 'Hired')

                                        <span class="badge bg-info text-dark">
                                            Hired
                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>

                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center">
                                    No applications found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-secondary">
            Back to Dashboard
        </a>
    </div>

</div>

</body>
</html>
