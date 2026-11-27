
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Company Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow mx-auto" style="max-width: 450px;">
        <div class="card-header bg-primary text-white text-center">
            <h3>Company Login</h3>
        </div>

        <div class="card-body p-4">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <p class="mb-1">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('company.login.submit') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Company Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}" required>
                </div>

                <div class="mb-2">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control" required>
                </div>

                <div class="text-end mb-3">
                    <a href="{{ route('company.password.recovery') }}"
                       class="text-decoration-none">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>
            </form>

            <p class="text-center mt-3">
                Don't have an account?
                <a href="{{ route('company.register') }}">Register</a>
            </p>

            <p class="text-center">
                <a href="/">Back to Home</a>
            </p>

        </div>
    </div>
</div>

</body>
</html>
