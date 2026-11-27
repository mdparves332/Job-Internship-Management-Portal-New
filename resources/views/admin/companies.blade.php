<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Companies</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            JobPortal Admin
        </a>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm">
            Back to Dashboard
        </a>
    </div>
</nav>

<div class="container mt-4">

    <h2 class="mb-4">Registered Companies</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>SL</th>
                            <th>Company Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Location</th>
                            <th>Website</th>
                            <th>Status</th>
                            <th>Update Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($companies as $company)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $company->company_name }}</td>

                                <td>{{ $company->email }}</td>

                                <td>{{ $company->phone ?? 'N/A' }}</td>

                                <td>{{ $company->location ?? 'N/A' }}</td>

                                <td>
                                    @if($company->website)
                                        <a href="{{ $company->website }}"
                                           target="_blank"
                                           rel="noopener noreferrer">
                                            Visit Website
                                        </a>
                                    @else
                                        N/A
                                    @endif
                                </td>

                                {{-- Company Status --}}
                                <td>
                                    @if($company->status == 'Approved')
                                        <span class="badge bg-success">
                                            Approved
                                        </span>

                                    @elseif($company->status == 'Rejected')
                                        <span class="badge bg-danger">
                                            Rejected
                                        </span>

                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                    @endif
                                </td>

                                {{-- Approve / Reject --}}
                                <td>
                                    <form action="{{ route('admin.companies.updateStatus', $company->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('PUT')

                                        <select name="status"
                                                class="form-select form-select-sm mb-2"
                                                required>

                                            <option value="Approved"
                                                {{ $company->status == 'Approved' ? 'selected' : '' }}>
                                                Approve
                                            </option>

                                            <option value="Rejected"
                                                {{ $company->status == 'Rejected' ? 'selected' : '' }}>
                                                Reject
                                            </option>

                                        </select>

                                        <button type="submit"
                                                class="btn btn-primary btn-sm w-100">
                                            Update
                                        </button>

                                    </form>
                                </td>

                                {{-- Action --}}
                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="{{ route('admin.companies.show', $company->id) }}"
                                           class="btn btn-info btn-sm">
                                            View
                                        </a>

                                        <form action="{{ route('admin.companies.destroy', $company->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this company?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center text-muted">
                                    No companies registered yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<footer class="text-center mt-5 p-3 bg-dark text-white">
    Job & Internship Portal Admin Panel
</footer>

</body>
</html>
