
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Recovery PIN Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Recovery PIN Management</span>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm">
            Admin Dashboard
        </a>
    </div>
</nav>

<div class="container py-4">

    <h3 class="mb-4">Manage Student & Company Recovery PIN</h3>

    @if(session('generated_pin'))
        <div class="alert alert-success">
            <h5>New Recovery PIN Generated Successfully!</h5>

            <p class="mb-1">
                <strong>Account Type:</strong>
                {{ session('generated_type') }}
            </p>

            <p class="mb-1">
                <strong>Account Name:</strong>
                {{ session('generated_account') }}
            </p>

            <p class="mb-1">
                <strong>New Recovery PIN:</strong>
                <span class="fs-4 fw-bold text-primary">
                    {{ session('generated_pin') }}
                </span>
            </p>

            <hr>

            <strong>Important:</strong>
            Verify the account owner's identity before securely sharing this PIN.
            This PIN is shown only once. Do not share it publicly.
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- STUDENT ACCOUNTS --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Student Accounts</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>PIN Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>

                            <td>
                                @if($student->recovery_pin)
                                    <span class="badge bg-success">PIN Set</span>
                                @else
                                    <span class="badge bg-danger">Not Set</span>
                                @endif
                            </td>

                            <td>
                                <form
                                    action="{{ route('admin.recovery-pins.student', $student->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Generate a new Recovery PIN for this student?')"
                                >
                                    @csrf

                                    <button type="submit" class="btn btn-primary btn-sm">
                                        Generate New PIN
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No student accounts found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>


    {{-- COMPANY ACCOUNTS --}}
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Company Accounts</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Company Name</th>
                        <th>Email</th>
                        <th>PIN Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($companies as $company)
                        <tr>
                            <td>{{ $company->id }}</td>
                            <td>{{ $company->company_name }}</td>
                            <td>{{ $company->email }}</td>

                            <td>
                                @if($company->recovery_pin)
                                    <span class="badge bg-success">PIN Set</span>
                                @else
                                    <span class="badge bg-danger">Not Set</span>
                                @endif
                            </td>

                            <td>
                                <form
                                    action="{{ route('admin.recovery-pins.company', $company->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Generate a new Recovery PIN for this company?')"
                                >
                                    @csrf

                                    <button type="submit" class="btn btn-dark btn-sm">
                                        Generate New PIN
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No company accounts found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>
