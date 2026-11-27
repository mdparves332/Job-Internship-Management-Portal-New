<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Report a Company</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a href="{{ route('student.dashboard') }}" class="navbar-brand">
            Job & Internship Portal
        </a>

        <a href="{{ route('student.dashboard') }}" class="btn btn-light btn-sm">
            Back to Dashboard
        </a>
    </div>
</nav>

<div class="container mt-5 mb-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">Report a Company</h4>
                </div>

                <div class="card-body p-4">

                    <p class="text-muted">
                        Submit a complaint if you experience fake job information,
                        unprofessional behavior, payment issues or other problems
                        involving a company.
                    </p>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('student.complaints.store') }}"
                          method="POST">

                        @csrf

                        <!-- Company Selection -->
                        <div class="mb-3">
                            <label class="form-label">
                                Select Company
                            </label>

                            <select name="company_id" class="form-select" required>
                                <option value="">Choose a Company</option>

                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->company_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Complaint Category -->
                        <div class="mb-3">
                            <label class="form-label">
                                Complaint Category
                            </label>

                            <select name="category" class="form-select" required>
                                <option value="">Select Category</option>

                                <option value="Fake Job" {{ old('category') == 'Fake Job' ? 'selected' : '' }}>
                                    Fake Job
                                </option>

                                <option value="Harassment" {{ old('category') == 'Harassment' ? 'selected' : '' }}>
                                    Harassment
                                </option>

                                <option value="Unprofessional Behavior" {{ old('category') == 'Unprofessional Behavior' ? 'selected' : '' }}>
                                    Unprofessional Behavior
                                </option>

                                <option value="Payment Issue" {{ old('category') == 'Payment Issue' ? 'selected' : '' }}>
                                    Payment Issue
                                </option>

                                <option value="Misleading Information" {{ old('category') == 'Misleading Information' ? 'selected' : '' }}>
                                    Misleading Information
                                </option>

                                <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>
                                    Other
                                </option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label">
                                Complaint Details
                            </label>

                            <textarea
                                name="description"
                                class="form-control"
                                rows="6"
                                placeholder="Describe your complaint in detail..."
                                required>{{ old('description') }}</textarea>

                            <small class="text-muted">
                                Minimum 10 characters and maximum 5000 characters.
                            </small>
                        </div>

                        <div class="alert alert-warning">
                            Please provide accurate information.
                            Your complaint will be reviewed by the Admin.
                        </div>

                        <button type="submit" class="btn btn-danger">
                            Submit Complaint
                        </button>

                        <a href="{{ route('student.dashboard') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
