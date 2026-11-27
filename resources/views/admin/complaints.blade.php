<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Complaints</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-bold">
            JobPortal Admin
        </a>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm">
            Dashboard
        </a>
    </div>
</nav>

<div class="container mt-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Complaints</h2>

        <span class="badge bg-primary fs-6">
            Total Complaints: {{ $complaints->count() }}
        </span>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($complaints->count() > 0)

        @foreach($complaints as $complaint)

            <div class="card shadow mb-4">

                <div class="card-header bg-dark text-white">
                    <div class="d-flex justify-content-between align-items-center">

                        <h5 class="mb-0">
                            Complaint #{{ $complaint->id }}
                        </h5>

                        @if($complaint->status == 'Pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($complaint->status == 'Under Review')
                            <span class="badge bg-info text-dark">Under Review</span>
                        @elseif($complaint->status == 'Resolved')
                            <span class="badge bg-success">Resolved</span>
                        @elseif($complaint->status == 'Rejected')
                            <span class="badge bg-danger">Rejected</span>
                        @else
                            <span class="badge bg-secondary">
                                {{ $complaint->status }}
                            </span>
                        @endif

                    </div>
                </div>

                <div class="card-body">

                    {{-- Complaint Information --}}
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <h6 class="text-primary">Complaint Reporter</h6>

                            <p class="mb-1">
                                <strong>Name:</strong>
                                {{ $complaint->reporter_name }}
                            </p>

                            <p class="mb-1">
                                <strong>Type:</strong>
                                {{ $complaint->reporter_type }}
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <h6 class="text-danger">Accused Person / Company</h6>

                            <p class="mb-1">
                                <strong>Name:</strong>
                                {{ $complaint->accused_name }}
                            </p>

                            <p class="mb-1">
                                <strong>Type:</strong>
                                {{ $complaint->accused_type }}
                            </p>
                        </div>

                    </div>

                    <hr>

                    <h6>Complaint Category</h6>
                    <p>{{ $complaint->category }}</p>

                    <h6>Complaint Description</h6>

                    <div class="bg-light border rounded p-3 mb-3">
                        {{ $complaint->description }}
                    </div>

                    <p class="text-muted">
                        <strong>Submitted Date:</strong>
                        {{ $complaint->created_at->format('d M Y, h:i A') }}
                    </p>

                    <hr>

                    {{-- Admin Update Form --}}
                    <h5 class="mb-3">Admin Review & Response</h5>

                    <form action="{{ route('admin.complaints.update', $complaint->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Update Complaint Status
                            </label>

                            <select name="status" class="form-select" required>

                                <option value="Pending"
                                    {{ $complaint->status == 'Pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="Under Review"
                                    {{ $complaint->status == 'Under Review' ? 'selected' : '' }}>
                                    Under Review
                                </option>

                                <option value="Resolved"
                                    {{ $complaint->status == 'Resolved' ? 'selected' : '' }}>
                                    Resolved
                                </option>

                                <option value="Rejected"
                                    {{ $complaint->status == 'Rejected' ? 'selected' : '' }}>
                                    Rejected
                                </option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Admin Response
                            </label>

                            <textarea name="admin_response"
                                      class="form-control"
                                      rows="3"
                                      maxlength="5000"
                                      placeholder="Write your response to this complaint...">{{ $complaint->admin_response }}</textarea>

                        </div>

                        <button type="submit" class="btn btn-success">
                            Update Complaint
                        </button>

                    </form>

                </div>

            </div>

        @endforeach

    @else

        <div class="card shadow text-center p-5">

            <h4>No Complaints Found</h4>

            <p class="text-muted">
                There are currently no complaints submitted by Students or Companies.
            </p>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                Back to Dashboard
            </a>

        </div>

    @endif

</div>

<footer class="text-center mt-5 p-3 bg-dark text-white">
    Job & Internship Portal Admin Panel
</footer>

</body>
</html>
