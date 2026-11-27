<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Complaints</title>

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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>My Complaints</h3>

        <a href="{{ route('company.complaints.create') }}"
           class="btn btn-danger">
            + Report a Student
        </a>
    </div>


    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    @if ($complaints->count() > 0)

        @foreach ($complaints as $complaint)

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-white d-flex justify-content-between align-items-center">

                    <strong>Complaint #{{ $complaint->id }}</strong>

                    @if ($complaint->status == 'Pending')
                        <span class="badge bg-warning text-dark">
                            Pending
                        </span>

                    @elseif ($complaint->status == 'Under Review')
                        <span class="badge bg-info text-dark">
                            Under Review
                        </span>

                    @elseif ($complaint->status == 'Resolved')
                        <span class="badge bg-success">
                            Resolved
                        </span>

                    @elseif ($complaint->status == 'Rejected')
                        <span class="badge bg-danger">
                            Rejected
                        </span>

                    @else
                        <span class="badge bg-secondary">
                            {{ $complaint->status }}
                        </span>
                    @endif

                </div>


                <div class="card-body">

                    <p>
                        <strong>Reported Student:</strong>
                        {{ $complaint->accused_name }}
                    </p>

                    <p>
                        <strong>Category:</strong>
                        {{ $complaint->category }}
                    </p>

                    <p>
                        <strong>Complaint Details:</strong>
                    </p>

                    <div class="bg-light p-3 rounded mb-3">
                        {{ $complaint->description }}
                    </div>


                    <p>
                        <strong>Submitted Date:</strong>
                        {{ $complaint->created_at->format('d M Y, h:i A') }}
                    </p>


                    <hr>

                    <h6 class="text-primary">Admin Response</h6>

                    @if ($complaint->admin_response)

                        <div class="alert alert-info mb-0">
                            {{ $complaint->admin_response }}
                        </div>

                    @else

                        <p class="text-muted mb-0">
                            No response from Admin yet.
                        </p>

                    @endif

                </div>

            </div>

        @endforeach

    @else

        <div class="card shadow-sm">
            <div class="card-body text-center py-5">

                <h5>No Complaints Found</h5>

                <p class="text-muted">
                    You have not submitted any complaints yet.
                </p>

                <a href="{{ route('company.complaints.create') }}"
                   class="btn btn-danger">
                    Submit Your First Complaint
                </a>

            </div>
        </div>

    @endif


    <a href="{{ route('company.dashboard') }}"
       class="btn btn-secondary mt-3">
        Back to Dashboard
    </a>

</div>

</body>
</html>
