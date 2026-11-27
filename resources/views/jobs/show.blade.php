<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Job Details</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a href="{{ route('jobs.index') }}" class="navbar-brand">
            Job & Internship Portal
        </a>

        @if(!session()->has('student_id'))
            <a href="{{ route('student.login') }}" class="btn btn-light btn-sm">
                Student Login
            </a>
        @endif
    </div>
</nav>

<div class="container mt-5 mb-5">

    <div class="card shadow mx-auto" style="max-width: 850px;">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Job Details</h4>
        </div>

        <div class="card-body p-4">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <p class="mb-0">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <h3 class="text-primary">{{ $job->job_title }}</h3>
            <h5 class="text-muted">{{ $job->company_name }}</h5>

            <hr>

            <p><strong>Location:</strong> {{ $job->location ?? 'Not specified' }}</p>

            <p><strong>Job Type:</strong> {{ $job->job_type }}</p>

            <p><strong>Salary:</strong> {{ $job->salary ?? 'Negotiable' }}</p>

            <p><strong>Deadline:</strong> {{ $job->deadline ?? 'Not specified' }}</p>

            <hr>

            <h5>Job Description</h5>
            <p>{{ $job->description }}</p>

            <h5>Requirements</h5>
            <p>{{ $job->requirements ?? 'No specific requirements provided.' }}</p>

            <hr>

            @if(session()->has('student_id'))

                <h5 class="text-primary mb-3">Apply for This Job</h5>

                <form action="{{ route('jobs.apply', $job->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Cover Letter</label>

                        <textarea
                            name="cover_letter"
                            class="form-control"
                            rows="5"
                            maxlength="3000"
                            placeholder="Write why you are interested in this job...">{{ old('cover_letter') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-success">
                        Apply Now
                    </button>
                </form>

            @else

                <div class="alert alert-info">
                    Please login with your Student Account to apply for this job.
                </div>

                <a href="{{ route('student.login') }}" class="btn btn-success">
                    Login to Apply
                </a>

            @endif

            <a href="{{ route('jobs.index') }}" class="btn btn-secondary mt-3">
                Back to Jobs
            </a>

        </div>
    </div>

</div>

</body>
</html>
