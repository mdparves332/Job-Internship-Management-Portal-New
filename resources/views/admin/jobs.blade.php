<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Jobs</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            Admin Panel
        </a>

        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-secondary btn-sm">
            Back to Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">

    <h2 class="mb-4">Manage All Jobs</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($jobs->count() > 0)

        <div class="card shadow-sm">
            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>SL</th>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Location</th>
                            <th>Job Type</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Update Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($jobs as $job)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $job->job_title }}</td>

                                <td>{{ $job->company_name }}</td>

                                <td>{{ $job->location ?? 'N/A' }}</td>

                                <td>{{ $job->job_type }}</td>

                                <td>{{ $job->deadline ?? 'N/A' }}</td>

                                <td>
                                    @if($job->status == 'Active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($job->status == 'Rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            {{ $job->status }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <form action="{{ route('admin.jobs.update', $job->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('PUT')

                                        <select name="status"
                                                class="form-select form-select-sm mb-2"
                                                required>

                                            <option value="Active"
                                                {{ $job->status == 'Active' ? 'selected' : '' }}>
                                                Approve
                                            </option>

                                            <option value="Rejected"
                                                {{ $job->status == 'Rejected' ? 'selected' : '' }}>
                                                Reject
                                            </option>

                                        </select>

                                        <button type="submit"
                                                class="btn btn-primary btn-sm">
                                            Update
                                        </button>

                                    </form>
                                </td>

                                <td>
                                    <form action="{{ route('admin.jobs.destroy', $job->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this job?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Delete
                                        </button>

                                    </form>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>
        </div>

    @else

        <div class="alert alert-info">
            No jobs available.
        </div>

    @endif

</div>

</body>
</html>
