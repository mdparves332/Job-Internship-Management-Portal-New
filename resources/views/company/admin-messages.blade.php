<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Messages</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="{{ route('company.dashboard') }}" class="navbar-brand">
            Company Panel
        </a>

        <a href="{{ route('company.dashboard') }}" class="btn btn-outline-light btn-sm">
            Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">

    <h3 class="mb-4">Admin Messages & Warnings</h3>

    <div class="alert alert-info">
        Here you can view messages and warnings sent by the Admin.
    </div>

    @if($messages->count() > 0)

        @foreach($messages as $msg)

            <div class="card shadow-sm mb-3">

                <div class="card-header d-flex justify-content-between align-items-center">

                    <strong>
                        {{ $msg->subject }}
                    </strong>

                    @if($msg->message_type == 'Warning')

                        <span class="badge bg-danger">
                            Warning
                        </span>

                    @else

                        <span class="badge bg-primary">
                            Message
                        </span>

                    @endif

                </div>

                <div class="card-body">

                    <p class="mb-3">
                        {{ $msg->message }}
                    </p>

                    <hr>

                    <small class="text-muted">
                        Sent by Admin:
                        {{ $msg->created_at->format('d M Y, h:i A') }}
                    </small>

                </div>

            </div>

        @endforeach

    @else

        <div class="alert alert-warning text-center">
            You have no messages from Admin.
        </div>

    @endif

</div>

</body>
</html>
