<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow p-4" style="width: 100%; max-width: 450px;">

        <h3 class="text-center mb-3">Forgot Password</h3>

        <p class="text-center text-muted">
            {{ ucfirst($type) }} Account Recovery
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="alert alert-info">
            Enter your registered email and 6-digit Recovery PIN
            to reset your password.
        </div>

        <form action="{{ route($type . '.password.recovery.verify') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Enter your registered email"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Recovery PIN</label>
                <input
                    type="password"
                    name="recovery_pin"
                    class="form-control"
                    placeholder="Enter 6-digit PIN"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    maxlength="6"
                    minlength="6"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Verify Recovery PIN
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route($type . '.login') }}">
                Back to Login
            </a>
        </div>

        <p class="text-muted text-center small mt-3 mb-0">
            Forgot your Recovery PIN too? Please contact Admin.
        </p>

    </div>
</div>

</body>
</html>
