<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            JobPortal Admin
        </a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm" type="submit">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container mt-4">

    <h2 class="mb-4">
        Welcome, {{ $admin->name }}!
    </h2>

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

    {{-- Dashboard Statistics --}}
    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white shadow h-100">
                <div class="card-body">
                    <h5>Total Students</h5>
                    <h2>{{ $totalStudents }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-info text-white shadow h-100">
                <div class="card-body">
                    <h5>Total Companies</h5>
                    <h2>{{ $totalCompanies }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white shadow h-100">
                <div class="card-body">
                    <h5>Total Jobs</h5>
                    <h2>{{ $totalJobs }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-warning text-dark shadow h-100">
                <div class="card-body">
                    <h5>Pending Jobs</h5>
                    <h2>{{ $pendingJobs }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-secondary text-white shadow h-100">
                <div class="card-body">
                    <h5>Total Applications</h5>
                    <h2>{{ $totalApplications }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-danger text-white shadow h-100">
                <div class="card-body">
                    <h5>Pending Applications</h5>
                    <h2>{{ $pendingApplications }}</h2>
                </div>
            </div>
        </div>

    </div>

    {{-- Admin Information --}}
    <div class="card shadow mt-4">
        <div class="card-body">

            <h4>Admin Information</h4>

            <p class="text-muted">
                View and update your admin name, email and password.
            </p>

            <button class="btn btn-primary"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#adminInformation">
                View Admin Information
            </button>

            <div class="collapse mt-4" id="adminInformation">

                <div class="card card-body bg-light">

                    <h5 class="mb-3">Your Admin Details</h5>

                    <form action="{{ route('admin.information.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Admin Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $admin->name) }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Admin Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $admin->email) }}"
                                   required>
                        </div>

                        <hr>

                        <h5>Change Password</h5>

                        <p class="text-muted">
                            Leave password fields empty if you do not want to change your password.
                        </p>

                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <div class="input-group">
                                <input type="password"
                                       name="current_password"
                                       id="current_password"
                                       class="form-control">

                                <button type="button"
                                        class="btn btn-outline-secondary"
                                        onclick="togglePassword('current_password', this)">
                                    Show
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <div class="input-group">
                                <input type="password"
                                       name="new_password"
                                       id="new_password"
                                       class="form-control">

                                <button type="button"
                                        class="btn btn-outline-secondary"
                                        onclick="togglePassword('new_password', this)">
                                    Show
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <div class="input-group">
                                <input type="password"
                                       name="new_password_confirmation"
                                       id="new_password_confirmation"
                                       class="form-control">

                                <button type="button"
                                        class="btn btn-outline-secondary"
                                        onclick="togglePassword('new_password_confirmation', this)">
                                    Show
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success">
                            Update Information
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Manage Recovery PINs --}}
    <div class="card shadow mt-4 border-warning">
        <div class="card-body">
            <h4 class="text-warning">Manage Recovery PINs</h4>

            <p class="text-muted">
                View and manage Recovery PIN requests for registered Students
                and Companies.
            </p>

            <a href="{{ route('admin.recovery-pins') }}"
               class="btn btn-warning">
                Manage Recovery PINs
            </a>
        </div>
    </div>

    {{-- Manage Students --}}
    <div class="card shadow mt-4">
        <div class="card-body">
            <h4>Manage Students</h4>
            <p class="text-muted">
                View registered students, check their information and delete student accounts.
            </p>
            <a href="{{ route('admin.students') }}" class="btn btn-primary">
                Manage Students
            </a>
        </div>
    </div>

    {{-- Manage Applications --}}
    <div class="card shadow mt-4">
        <div class="card-body">
            <h4>Manage Applications</h4>
            <p class="text-muted">
                View and manage student job applications.
            </p>
            <a href="{{ route('admin.applications') }}" class="btn btn-primary">
                View Applications
            </a>
        </div>
    </div>

    {{-- Manage All Jobs --}}
    <div class="card shadow mt-4">
        <div class="card-body">
            <h4>Manage All Jobs</h4>
            <p class="text-muted">
                View, approve, reject and delete jobs posted by companies.
            </p>
            <a href="{{ route('admin.jobs') }}" class="btn btn-success">
                Manage Jobs
            </a>
        </div>
    </div>

    {{-- Manage Companies --}}
    <div class="card shadow mt-4">
        <div class="card-body">
            <h4>Manage Companies</h4>
            <p class="text-muted">
                View company details and manage registered companies.
            </p>
            <a href="{{ route('admin.companies') }}" class="btn btn-info text-white">
                Manage Companies
            </a>
        </div>
    </div>

    {{-- Manage Complaints --}}
    <div class="card shadow mt-4 border-danger">
        <div class="card-body">
            <h4 class="text-danger">Manage Complaints</h4>

            <p class="text-muted">
                View complaints submitted by Students and Companies.
                Review complaints, update their status and send Admin responses.
            </p>

            <a href="{{ route('admin.complaints') }}"
               class="btn btn-danger">
                Manage Complaints
            </a>
        </div>
    </div>

    {{-- Admin Warning & Message Management --}}
    <div class="card shadow mt-4 border-primary">
        <div class="card-body">

            <h4 class="text-primary">Warning & Message Management</h4>

            <p class="text-muted">
                Send important messages and behavior warnings to Students
                and Companies. View previously sent messages and their read status.
            </p>

            <a href="{{ route('admin.messages') }}"
               class="btn btn-primary">
                Manage Warnings & Messages
            </a>

        </div>
    </div>

</div>

<footer class="text-center mt-5 p-3 bg-dark text-white">
    Job & Internship Portal Admin Panel
</footer>

<script>
    function togglePassword(id, button) {
        const input = document.getElementById(id);

        if (input.type === "password") {
            input.type = "text";
            button.innerText = "Hide";
        } else {
            input.type = "password";
            button.innerText = "Show";
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
