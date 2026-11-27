<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Applications</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container-fluid py-5 px-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Job Applications</h2>

        <a href="{{ route('company.dashboard') }}"
           class="btn btn-secondary">
            Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($applications->count() > 0)

        <div class="card shadow-sm">
            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>SL</th>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>University</th>
                            <th>Job Title</th>
                            <th>Cover Letter</th>
                            <th>CV</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                            <th>Application Action</th>
                            <th>Viva Management</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($applications as $application)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $application->student->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $application->student->email ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $application->student->university ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $application->job->job_title ?? 'N/A' }}
                                </td>

                                <td style="min-width: 180px;">
                                    {{ $application->cover_letter ?? 'N/A' }}
                                </td>

                                {{-- Student CV --}}
                                <td>
                                    @if($application->student && $application->student->cv)

                                        <div class="d-flex flex-column gap-2">

                                            <a href="{{ route('company.applications.viewCv', $application->id) }}"
                                               target="_blank"
                                               class="btn btn-success btn-sm">
                                                View CV
                                            </a>

                                            <a href="{{ route('company.applications.downloadCv', $application->id) }}"
                                               class="btn btn-primary btn-sm">
                                                Download CV
                                            </a>

                                        </div>

                                    @else

                                        <span class="badge bg-warning text-dark">
                                            CV Not Uploaded
                                        </span>

                                    @endif
                                </td>

                                <td>
                                    {{ $application->created_at->format('d M Y') }}
                                </td>

                                {{-- Application Status --}}
                                <td>
                                    @if($application->status == 'Pending')
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                    @elseif($application->status == 'Shortlisted')
                                        <span class="badge bg-info text-dark">
                                            Shortlisted
                                        </span>
                                    @elseif($application->status == 'Rejected')
                                        <span class="badge bg-danger">
                                            Rejected
                                        </span>
                                    @elseif($application->status == 'Hired')
                                        <span class="badge bg-success">
                                            Hired
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ $application->status }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Update Application Status --}}
                                <td style="min-width: 150px;">

                                    <form action="{{ route('company.applications.update', $application->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('PUT')

                                        <select name="status"
                                                class="form-select mb-2"
                                                required>

                                            <option value="Pending"
                                                {{ $application->status == 'Pending' ? 'selected' : '' }}>
                                                Pending
                                            </option>

                                            <option value="Shortlisted"
                                                {{ $application->status == 'Shortlisted' ? 'selected' : '' }}>
                                                Shortlisted
                                            </option>

                                            <option value="Rejected"
                                                {{ $application->status == 'Rejected' ? 'selected' : '' }}>
                                                Rejected
                                            </option>

                                            <option value="Hired"
                                                {{ $application->status == 'Hired' ? 'selected' : '' }}>
                                                Hired
                                            </option>

                                        </select>

                                        <button type="submit"
                                                class="btn btn-primary btn-sm">
                                            Update
                                        </button>

                                    </form>

                                </td>

                                {{-- Viva Management --}}
                                <td style="min-width: 170px;">

                                    @if($application->status == 'Shortlisted')

                                        @if($application->vivaInvitation)

                                            <div class="mb-2">

                                                @if($application->vivaInvitation->status == 'Submitted')
                                                    <span class="badge bg-success">
                                                        Viva Submitted
                                                    </span>

                                                @elseif($application->vivaInvitation->status == 'In Progress')
                                                    <span class="badge bg-warning text-dark">
                                                        In Progress
                                                    </span>

                                                @elseif($application->vivaInvitation->status == 'Expired')
                                                    <span class="badge bg-danger">
                                                        Expired
                                                    </span>

                                                @else
                                                    <span class="badge bg-info text-dark">
                                                        Scheduled
                                                    </span>
                                                @endif

                                            </div>

                                            <a href="{{ route('company.viva.results', $application->vivaInvitation->id) }}"
                                               class="btn btn-success btn-sm mb-2 w-100">
                                                View Viva Details
                                            </a>

                                            @if(!$application->vivaInvitation->started_at)
                                                <a href="{{ route('company.viva.create', $application->id) }}"
                                                   class="btn btn-primary btn-sm w-100">
                                                    Manage Invitation
                                                </a>
                                            @endif

                                        @else

                                            <a href="{{ route('company.viva.create', $application->id) }}"
                                               class="btn btn-success btn-sm w-100">
                                                Send Viva Invitation
                                            </a>

                                        @endif

                                    @else

                                        <span class="text-muted small">
                                            Shortlist applicant first
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>
        </div>

    @else

        <div class="alert alert-info">
            No applications received for your jobs yet.
        </div>

    @endif

</div>

</body>
</html>
