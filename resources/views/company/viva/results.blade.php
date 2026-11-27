<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Viva Results</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('company.dashboard') }}">
            Company Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">

    <a href="{{ route('company.applications') }}" class="btn btn-secondary mb-3">
        Back to Applications
    </a>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Viva Information</h4>
        </div>

        <div class="card-body">
            <h5>{{ $invitation->jobApplication->student->name ?? 'Student' }}</h5>

            <p>
                <strong>Job:</strong>
                {{ $invitation->jobApplication->job->title ?? 'N/A' }}
            </p>

            <p><strong>Viva Type:</strong> {{ $invitation->viva_type }}</p>

            <p>
                <strong>Scheduled Date:</strong>
                {{ $invitation->viva_date->format('d M Y') }}
            </p>

            <p>
                <strong>Scheduled Time:</strong>
                {{ \Carbon\Carbon::parse($invitation->viva_time)->format('h:i A') }}
            </p>

            <p>
                <strong>Status:</strong>
                @if($invitation->status === 'Submitted')
                    <span class="badge bg-success">Submitted</span>
                @elseif($invitation->status === 'In Progress')
                    <span class="badge bg-warning text-dark">In Progress</span>
                @elseif($invitation->status === 'Expired')
                    <span class="badge bg-danger">Expired</span>
                @else
                    <span class="badge bg-secondary">{{ $invitation->status }}</span>
                @endif
            </p>

            @if($invitation->started_at)
                <p>
                    <strong>Started At:</strong>
                    {{ $invitation->started_at->format('d M Y, h:i A') }}
                </p>
            @endif

            @if($invitation->submitted_at)
                <p>
                    <strong>Submitted At:</strong>
                    {{ $invitation->submitted_at->format('d M Y, h:i A') }}
                </p>
            @endif
        </div>
    </div>

    @if($invitation->viva_type === 'Offline')

        <div class="alert alert-info">
            This is an Offline Viva. There are no online answers to display.
            <br>
            <strong>Location:</strong> {{ $invitation->location }}
        </div>

    @else

        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Online Viva Answers</h5>
            </div>

            <div class="card-body">

                @if($invitation->submitted_at)

                    @foreach($invitation->questions as $index => $assigned)

                        <div class="border rounded p-3 mb-3">
                            <h6>
                                Question {{ $index + 1 }}:
                            </h6>

                            <p class="fw-semibold">
                                {{ $assigned->vivaQuestion->question }}
                            </p>

                            <hr>

                            <strong>Student Answer:</strong>

                            <p class="mt-2 mb-0">
                                {{ $assigned->answer ?: 'No answer provided.' }}
                            </p>
                        </div>

                    @endforeach

                @elseif($invitation->started_at)

                    <div class="alert alert-warning">
                        Student has started the Viva but has not submitted the answers yet.
                    </div>

                @else

                    <div class="alert alert-info">
                        Student has not started the Viva yet.
                    </div>

                @endif

            </div>
        </div>

    @endif

</div>

</body>
</html>
