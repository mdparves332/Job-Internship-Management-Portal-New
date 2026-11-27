<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Post a Job</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a href="{{ route('student.dashboard') }}"
           class="navbar-brand">Job & Internship Portal</a>
    </div>
</nav>

<div class="container mt-5 mb-5">

    <div class="card shadow mx-auto" style="max-width: 750px;">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Post a New Job</h4>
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

            <form action="{{ route('jobs.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Job Title</label>
                    <input type="text" name="job_title"
                           class="form-control"
                           value="{{ old('job_title') }}"
                           placeholder="Example: Software Developer"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Company Name</label>
                    <input type="text" name="company_name"
                           class="form-control"
                           value="{{ old('company_name') }}"
                           placeholder="Enter company name"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location"
                           class="form-control"
                           value="{{ old('location') }}"
                           placeholder="Example: Dhaka, Bangladesh">
                </div>

                <div class="mb-3">
                    <label class="form-label">Job Type</label>
                    <select name="job_type" class="form-select" required>
                        <option value="">Select Job Type</option>
                        <option value="Full-time">Full-time</option>
                        <option value="Part-time">Part-time</option>
                        <option value="Internship">Internship</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Salary</label>
                    <input type="text" name="salary"
                           class="form-control"
                           value="{{ old('salary') }}"
                           placeholder="Example: 20000 - 30000 BDT">
                </div>

                <div class="mb-3">
                    <label class="form-label">Job Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="4"
                              required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Requirements</label>
                    <textarea name="requirements"
                              class="form-control"
                              rows="4">{{ old('requirements') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Application Deadline</label>
                    <input type="date" name="deadline"
                           class="form-control"
                           value="{{ old('deadline') }}">
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Publish Job
                </button>

            </form>

        </div>
    </div>
</div>

</body>
</html>
