<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Applications</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a href="{{ route('student.dashboard') }}" class="navbar-brand">
            Job & Internship Portal
        </a>

        <a href="{{ route('jobs.index') }}" class="btn btn-light btn-sm">
            Browse Jobs
        </a>
    </div>
</nav>

<div class="container mt-5">

    <h2 class="mb-4">My Applications</h2>

    @if($applications->count() > 0)

        <div class="table-responsive">

            <table class="table table-bordered table-striped bg-white">

                <thead class="table-primary">
                    <tr>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Job Type</th>
                        <th>Applied Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($applications as $application)

                        <tr>
                            <td>
                                {{ $application->job->job_title ?? 'Job unavailable' }}
                            </td>

                            <td>
                                {{ $application->job->company_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $application->job->job_type ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $application->created_at->format('d M Y') }}
                            </td>

                            <td>
                                @if($application->status == 'Pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($application->status == 'Approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($application->status == 'Rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ $application->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="alert alert-info">
            You have not applied for any jobs yet.
        </div>

    @endif

    <a href="{{ route('jobs.index') }}" class="btn btn-primary mt-3">
        Find More Jobs
    </a>

</div>

</body>
</html>
