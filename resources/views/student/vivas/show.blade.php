<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Viva Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('student.vivas') }}">My Viva Invitations</a>
    </div>
</nav>

<div class="container py-5">

    <a href="{{ route('student.vivas') }}" class="btn btn-secondary mb-3">
        Back to Viva List
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Viva Invitation Details</h4>
        </div>

        <div class="card-body">
            <h5>{{ $invitation->jobApplication->job->title ?? 'Job Title' }}</h5>

            <p><strong>Viva Type:</strong> {{ $invitation->viva_type }}</p>
            <p><strong>Date:</strong> {{ $invitation->viva_date->format('d M Y') }}</p>
            <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($invitation->viva_time)->format('h:i A') }}</p>
            <p><strong>Status:</strong> {{ $invitation->status }}</p>

            @if($invitation->instructions)
                <div class="alert alert-info">
                    <strong>Instructions:</strong><br>
                    {{ $invitation->instructions }}
                </div>
            @endif

            @if($invitation->viva_type === 'Offline')
                <hr>
                <h5>Offline Viva Information</h5>
                <p><strong>Location:</strong></p>
                <p>{{ $invitation->location }}</p>
            @endif
        </div>
    </div>

    @if($invitation->viva_type === 'Offline')

        <div class="alert alert-info">
            This is an Offline Viva. Please attend the interview at the scheduled date, time and location.
        </div>

    @elseif($invitation->submitted_at)

        <div class="alert alert-success">
            <h5>Viva Submitted Successfully!</h5>
            <p class="mb-0">
                Submitted At:
                {{ $invitation->submitted_at->format('d M Y, h:i A') }}
            </p>
        </div>

    @elseif($invitation->started_at)

        @if(now()->greaterThan($invitation->deadline_at))

            <div class="alert alert-danger">
                <h5>Viva Time Expired</h5>
                Your 15-minute Viva time has ended. Late submission is not allowed.
            </div>

        @else

            <div class="card shadow-sm">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Online Viva Questions</h5>
                    <span class="badge bg-light text-dark fs-6">
                        Time Left: <span id="countdown">15:00</span>
                    </span>
                </div>

                <div class="card-body">

                    <div class="alert alert-warning">
                        You have 10 questions and 15 minutes to complete this Viva.
                        Submit before the countdown ends. The server checks the actual deadline.
                    </div>

                    <form method="POST"
                          action="{{ route('student.vivas.submit', $invitation->id) }}"
                          id="vivaForm">

                        @csrf

                        @foreach($invitation->questions as $index => $assigned)

                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    Question {{ $index + 1 }}:
                                    {{ $assigned->vivaQuestion->question }}
                                </label>

                                <textarea
                                    name="answers[{{ $assigned->id }}]"
                                    class="form-control"
                                    rows="4"
                                    maxlength="5000"
                                    required
                                    placeholder="Write your answer here...">{{ old('answers.'.$assigned->id, $assigned->answer) }}</textarea>
                            </div>

                        @endforeach

                        <button type="submit" class="btn btn-success btn-lg" id="submitButton">
                            Submit Viva Answers
                        </button>

                    </form>

                </div>
            </div>

            @if($invitation->deadline_at)
                <script>
                    const deadlineTime = {{ $invitation->deadline_at->timestamp * 1000 }};
                    const countdownElement = document.getElementById('countdown');
                    const submitButton = document.getElementById('submitButton');
                    const vivaForm = document.getElementById('vivaForm');

                    function updateCountdown() {
                        const remaining = deadlineTime - Date.now();

                        if (remaining <= 0) {
                            countdownElement.textContent = '00:00';
                            submitButton.disabled = true;
                            submitButton.textContent = 'Time Expired';
                            return;
                        }

                        const minutes = Math.floor(remaining / 60000);
                        const seconds = Math.floor((remaining % 60000) / 1000);

                        countdownElement.textContent =
                            String(minutes).padStart(2, '0') + ':' +
                            String(seconds).padStart(2, '0');
                    }

                    updateCountdown();
                    setInterval(updateCountdown, 1000);

                    vivaForm.addEventListener('submit', function(event) {
                        if (Date.now() > deadlineTime) {
                            event.preventDefault();
                            alert('Viva time is over. Submission is not allowed.');
                        }
                    });
                </script>
            @endif

        @endif

    @elseif($invitation->status === 'Expired')

        <div class="alert alert-danger">
            This Viva invitation has expired.
        </div>

    @else

        @php
            $scheduledTime = \Carbon\Carbon::parse(
                $invitation->viva_date->format('Y-m-d') . ' ' . $invitation->viva_time
            );
            $canStart = now()->greaterThanOrEqualTo($scheduledTime);
        @endphp

        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Online Viva Examination</h5>
                <p>Total Questions: {{ $invitation->total_questions }}</p>
                <p>Duration: {{ $invitation->duration_minutes }} Minutes</p>

                @if($canStart)
                    <form method="POST" action="{{ route('student.vivas.start', $invitation->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg">
                            Start Online Viva
                        </button>
                    </form>
                @else
                    <div class="alert alert-warning">
                        Your Viva has not started yet.
                        <br>
                        Scheduled Time: {{ $scheduledTime->format('d M Y, h:i A') }}
                    </div>
                @endif
            </div>
        </div>

    @endif

</div>

</body>
</html>
