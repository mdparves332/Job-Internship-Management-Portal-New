<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Report a Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="{{ route('company.dashboard') }}" class="navbar-brand">
            Company Panel
        </a>
    </div>
</nav>

<div class="container mt-5 mb-5">

    <div class="card shadow mx-auto" style="max-width: 750px;">

        <div class="card-header bg-danger text-white">
            <h4 class="mb-0">Report a Student</h4>
        </div>

        <div class="card-body p-4">

            <p class="text-muted">
                Submit a complaint about a student. The Admin will review your complaint.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('company.complaints.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Select Student</label>

                    <select name="student_id" class="form-select" required>
                        <option value="">-- Select Student --</option>

                        @foreach ($students as $student)
                            <option value="{{ $student->id }}"
                                {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->name }} ({{ $student->email }})
                            </option>
                        @endforeach

                    </select>
                </div>


                <div class="mb-3">
                    <label class="form-label">Complaint Category</label>

                    <select name="category" class="form-select" required>

                        <option value="">-- Select Category --</option>

                        <option value="Fake Job">Fake Job</option>

                        <option value="Harassment">Harassment</option>

                        <option value="Unprofessional Behavior">Unprofessional Behavior</option>

                        <option value="Payment Issue">Payment Issue</option>

                        <option value="Misleading Information">Misleading Information</option>

                        <option value="Other">Other</option>

                    </select>
                </div>


                <div class="mb-3">
                    <label class="form-label">Complaint Details</label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="6"
                        placeholder="Describe your complaint in detail..."
                        required>{{ old('description') }}</textarea>

                    <small class="text-muted">
                        Minimum 10 characters, maximum 5000 characters.
                    </small>
                </div>


                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-danger">
                        Submit Complaint
                    </button>

                    <a href="{{ route('company.complaints.index') }}"
                       class="btn btn-secondary">
                        My Complaints
                    </a>

                    <a href="{{ route('company.dashboard') }}"
                       class="btn btn-outline-dark">
                        Dashboard
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
