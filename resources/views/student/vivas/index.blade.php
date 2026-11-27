<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>My Viva Invitations</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a href="{{ route('student.dashboard') }}" class="navbar-brand">
            Job & Internship Portal
        </a>

        <a href="{{ route('student.dashboard') }}" class="btn btn-outline-light btn-sm">
            Dashboard
        </a>

    </div>
</nav>


<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>My Viva Invitations</h2>
            <p class="text-muted mb-0">
                View your Offline and Online Viva invitations.
            </p>
        </div>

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


    @if($invitations->count() > 0)

        <div class="row">

            @foreach($invitations as $invitation)

                <div class="col-md-6 col-lg-6 mb-4">

                    <div class="card shadow-sm h-100">

                        <div class="card-header bg-white d-flex justify-content-between">

                            <strong>
                                {{ $invitation->jobApplication->job->title ?? 'Job Position' }}
                            </strong>

                            @if($invitation->viva_type == 'Online')
                                <span class="badge bg-primary">Online Viva</span>
                            @else
                                <span class="badge bg-success">Offline Viva</span>
                            @endif

                        </div>


                        <div class="card-body">

                            <p>
                                <strong>Viva Date:</strong>

                                {{ \Carbon\Carbon::parse($invitation->viva_date)->format('d M Y') }}
                            </p>


                            <p>
                                <strong>Viva Time:</strong>

                                {{ \Carbon\Carbon::parse($invitation->viva_time)->format('h:i A') }}
                            </p>


                            @if($invitation->viva_type == 'Offline')

                                <p>
                                    <strong>Location:</strong>

                                    {{ $invitation->location }}
                                </p>

                            @else

                                <p>
                                    <strong>Total Questions:</strong>
                                    {{ $invitation->total_questions }}
                                </p>

                                <p>
                                    <strong>Duration:</strong>
                                    {{ $invitation->duration_minutes }} Minutes
                                </p>

                            @endif


                            @if($invitation->instructions)

                                <div class="alert alert-info">

                                    <strong>Instructions:</strong>

                                    <p class="mb-0">
                                        {{ $invitation->instructions }}
                                    </p>

                                </div>

                            @endif


                            <p class="mb-3">

                                <strong>Status:</strong>

                                @if($invitation->status == 'Scheduled')

                                    <span class="badge bg-warning text-dark">
                                        Scheduled
                                    </span>

                                @elseif($invitation->status == 'In Progress')

                                    <span class="badge bg-primary">
                                        In Progress
                                    </span>

                                @elseif($invitation->status == 'Submitted')

                                    <span class="badge bg-success">
                                        Submitted
                                    </span>

                                @elseif($invitation->status == 'Expired')

                                    <span class="badge bg-danger">
                                        Expired
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        {{ $invitation->status }}
                                    </span>

                                @endif

                            </p>


                            <a
                                href="{{ route('student.vivas.show', $invitation->id) }}"
                                class="btn btn-primary w-100"
                            >
                                View Viva Details
                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="card shadow-sm">

            <div class="card-body text-center py-5">

                <h4>No Viva Invitations Yet</h4>

                <p class="text-muted mb-0">
                    You will see your Viva invitation here when a company schedules one.
                </p>

            </div>

        </div>

    @endif

</div>

</body>
</html>
