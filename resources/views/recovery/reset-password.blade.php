<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow p-4" style="width: 100%; max-width: 450px;">

        <h3 class="text-center mb-3">Reset Password</h3>

        <p class="text-center text-muted">
            {{ ucfirst($type) }} Account
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="alert alert-success">
            Recovery PIN verified successfully.
            Set your new password below.
        </div>

        <form action="{{ route($type . '.password.recovery.update') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input
                    type="password"
                    name="new_password"
                    class="form-control"
                    placeholder="Enter new password"
                    minlength="8"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input
                    type="password"
                    name="new_password_confirmation"
                    class="form-control"
                    placeholder="Confirm new password"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit" class="btn btn-success w-100">
                Reset Password
            </button>
        </form>

    </div>
</div>

</body>
</html>
