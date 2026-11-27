<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job & Internship Management Portal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="/">Job & Internship Portal</a>

        <div>
            <a href="{{ route('student.login') }}" class="btn btn-light btn-sm">Student Login</a>
            <a href="{{ route('company.login') }}" class="btn btn-warning btn-sm">Company Login</a>
            <a href="{{ route('admin.login') }}" class="btn btn-success btn-sm">Admin Login</a>
        </div>
    </div>
</nav>

<div class="container text-center py-5">
    <h1 class="display-4 fw-bold">Welcome to Job & Internship Portal</h1>

    <p class="lead mt-3">
        Find Jobs, Apply for Internships and Build Your Career.
    </p>

    <div class="mt-4">
        <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-lg">
            Explore Jobs
        </a>

        <a href="{{ route('student.register') }}" class="btn btn-success btn-lg">
            Student Registration
        </a>

        <a href="{{ route('company.register') }}" class="btn btn-warning btn-lg">
            Company Registration
        </a>
    </div>
</div>

</body>
</html>