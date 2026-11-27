<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Company Recovery PIN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="{{ route('company.dashboard') }}" class="navbar-brand">
            Company Dashboard
        </a>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Manage Company Recovery PIN</h4>
                </div>

                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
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

                    @if($company->recovery_pin)
                        <div class="alert alert-success">
                            Your Company Recovery PIN is already set.
                            You can change it below.
                        </div>
                    @else
                        <div class="alert alert-warning">
                            Your Company Recovery PIN is not set yet.
                        </div>
                    @endif

                    <p class="text-muted">
                        Set a 6-digit Recovery PIN for your Company Account.
                        You can use it for password recovery if you forget
                        your account password. Keep it private.
                    </p>

                    <form action="{{ route('company.recovery-pin.update') }}"
                          method="POST">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">
                                Current Account Password
                            </label>

                            <input
                                type="password"
                                name="current_password"
                                class="form-control"
                                placeholder="Enter current password"
                                required
                                autocomplete="current-password">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                New Recovery PIN (6 digits)
                            </label>

                            <input
                                type="password"
                                name="recovery_pin"
                                class="form-control"
                                inputmode="numeric"
                                pattern="[0-9]{6}"
                                maxlength="6"
                                minlength="6"
                                placeholder="Enter 6-digit PIN"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Confirm Recovery PIN
                            </label>

                            <input
                                type="password"
                                name="recovery_pin_confirmation"
                                class="form-control"
                                inputmode="numeric"
                                pattern="[0-9]{6}"
                                maxlength="6"
                                minlength="6"
                                placeholder="Re-enter 6-digit PIN"
                                required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Set / Change Recovery PIN
                        </button>

                    </form>

                    <a href="{{ route('company.dashboard') }}"
                       class="btn btn-secondary w-100 mt-3">
                        Back to Dashboard
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
