<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Explore Jobs</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a href="{{ url('/') }}" class="navbar-brand">
            Job & Internship Portal
        </a>

        <a href="{{ route('student.login') }}" class="btn btn-light btn-sm">
            Student Login
        </a>
    </div>
</nav>

<div class="container mt-5">

    <h2 class="mb-2">Explore Jobs</h2>
    <p class="text-muted mb-4">
        Browse available jobs. Login as a student to apply.
    </p>

    @if($jobs->count() > 0)

        <div class="row g-4">

            @foreach($jobs as $job)

                <div class="col-md-6 col-lg-4">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <h5 class="card-title text-primary">
                                {{ $job->job_title }}
                            </h5>

                            <h6 class="text-muted">
                                {{ $job->company_name }}
                            </h6>

                            <hr>

                            <p>
                                <strong>Location:</strong>
                                {{ $job->location ?? 'Not specified' }}
                            </p>

                            <p>
                                <strong>Job Type:</strong>
                                {{ $job->job_type }}
                            </p>

                            <p>
                                <strong>Salary:</strong>
                                {{ $job->salary ?? 'Negotiable' }}
                            </p>

                            <p>
                                <strong>Deadline:</strong>
                                {{ $job->deadline ?? 'Not specified' }}
                            </p>

                            <!-- Only View Details. No Apply Button -->
                            <a href="{{ route('jobs.show', $job->id) }}"
                               class="btn btn-primary w-100">
                                View Details
                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="alert alert-info">
            No jobs available right now.
        </div>

    @endif

</div>

</body>
</html>
