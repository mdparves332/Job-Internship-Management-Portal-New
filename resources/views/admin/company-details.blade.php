<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Company Details</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            JobPortal Admin
        </a>

        <a href="{{ route('admin.companies') }}" class="btn btn-light btn-sm">
            Back to Companies
        </a>
    </div>
</nav>

<div class="container mt-5">

    <h2 class="mb-4">Company Details</h2>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">{{ $company->company_name }}</h4>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="30%">Company Name</th>
                    <td>{{ $company->company_name }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $company->email }}</td>
                </tr>

                <tr>
                    <th>Phone</th>
                    <td>{{ $company->phone ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Website</th>
                    <td>
                        @if($company->website)
                            <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer">
                                {{ $company->website }}
                            </a>
                        @else
                            N/A
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Location</th>
                    <td>{{ $company->location ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $company->description ?? 'N/A' }}</td>
                </tr>

                <tr>
                    <th>Registration Date</th>
                    <td>{{ $company->created_at->format('d M Y') }}</td>
                </tr>

            </table>

            <a href="{{ route('admin.companies') }}" class="btn btn-secondary">
                Back
            </a>

        </div>
    </div>

</div>

<footer class="text-center mt-5 p-3 bg-dark text-white">
    Job & Internship Portal Admin Panel
</footer>

</body>
</html>
