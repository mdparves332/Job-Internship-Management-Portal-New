<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Company Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="card shadow mx-auto" style="max-width: 650px;">

        <div class="card-header bg-primary text-white text-center">
            <h3>Company Registration</h3>
            <p class="mb-0">Job & Internship Management Portal</p>
        </div>

        <div class="card-body p-4">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p class="mb-1">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('company.register.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Company Name</label>
                    <input type="text" name="company_name"
                           class="form-control"
                           value="{{ old('company_name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Website</label>
                    <input type="url" name="website"
                           class="form-control"
                           placeholder="https://example.com">
                </div>

                <div class="mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Company Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3"></textarea>
                </div>

                <hr>

                <h5 class="text-primary mb-3">Account Security</h5>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control" required>
                </div>

                <div class="alert alert-info">
                    <strong>Important:</strong>
                    Create a 6-digit Recovery PIN.
                    You will need this PIN if you forget your password.
                    Keep it private and do not share it.
                </div>

                <div class="mb-3">
                    <label class="form-label">Recovery PIN (6 Digits)</label>
                    <input type="password"
                           name="recovery_pin"
                           class="form-control"
                           inputmode="numeric"
                           pattern="[0-9]{6}"
                           maxlength="6"
                           minlength="6"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Recovery PIN</label>
                    <input type="password"
                           name="recovery_pin_confirmation"
                           class="form-control"
                           inputmode="numeric"
                           pattern="[0-9]{6}"
                           maxlength="6"
                           minlength="6"
                           required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Register Company
                </button>

            </form>

            <p class="text-center mt-3">
                Already registered?
                <a href="{{ route('company.login') }}">Login</a>
            </p>

        </div>
    </div>
</div>

</body>
</html>
