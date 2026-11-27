<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Complaints</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a href="{{ route('student.dashboard') }}" class="navbar-brand">
            Job & Internship Portal
        </a>

        <a href="{{ route('student.dashboard') }}" class="btn btn-light btn-sm">
            Dashboard
        </a>
    </div>
</nav>

<div class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Complaints</h2>

        <a href="{{ route('student.complaints.create') }}"
           class="btn btn-danger">
            + New Complaint
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($complaints->count() > 0)

        <div class="card shadow">
            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Company</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Admin Response</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($complaints as $complaint)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $complaint->accused_name }}
                                    </td>

                                    <td>
                                        {{ $complaint->category }}
                                    </td>

                                    <td>
                                        {{ $complaint->description }}
                                    </td>

                                    <td>
                                        @if($complaint->status == 'Pending')
                                            <span class="badge bg-warning text-dark">
                                                Pending
                                            </span>

                                        @elseif($complaint->status == 'Under Review')
                                            <span class="badge bg-info text-dark">
                                                Under Review
                                            </span>

                                        @elseif($complaint->status == 'Resolved')
                                            <span class="badge bg-success">
                                                Resolved
                                            </span>

                                        @elseif($complaint->status == 'Rejected')
                                            <span class="badge bg-danger">
                                                Rejected
                                            </span>

                                        @else
                                            <span class="badge bg-secondary">
                                                {{ $complaint->status }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($complaint->admin_response)
                                            {{ $complaint->admin_response }}
                                        @else
                                            <span class="text-muted">
                                                No response yet
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $complaint->created_at->format('d M Y') }}
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    @else

        <div class="card shadow text-center p-5">
            <h4>No Complaints Found</h4>

            <p class="text-muted">
                You have not submitted any complaints yet.
            </p>

            <div>
                <a href="{{ route('student.complaints.create') }}"
                   class="btn btn-danger">
                    Submit Your First Complaint
                </a>
            </div>
        </div>

    @endif

</div>

</body>
</html>
