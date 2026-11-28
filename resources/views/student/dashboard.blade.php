<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Job & Internship Portal</span>

        <form action="{{ route('student.logout') }}" method="POST">
            @csrf
            <button class="btn btn-light btn-sm" type="submit">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-5">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body p-4">

            {{-- STUDENT PROFILE HEADER --}}

            <div class="d-flex flex-column flex-md-row align-items-center gap-3 mb-4">

                @if($student->profile_picture)

                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($student->profile_picture, now()->addMinutes(30)) }}"
                        alt="Student Profile Picture"
                        class="rounded-circle border shadow"
                        width="100"
                        height="100"
                        style="object-fit: cover;"
                    >

                @else

                    <div
                        class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center shadow"
                        style="width:100px; height:100px; font-size:35px;"
                    >
                        {{ strtoupper(substr($student->name, 0, 1)) }}
                    </div>

                @endif

                <div class="text-center text-md-start">
                    <h2 class="mb-1">Welcome, {{ $student->name }}!</h2>

                    <p class="text-muted mb-2">
                        Welcome to your Student Dashboard.
                    </p>

                    <a href="{{ route('student.profile') }}"
                       class="btn btn-outline-primary btn-sm">
                        View My Profile
                    </a>
                </div>

            </div>

            <hr>

            {{-- PROFILE PICTURE UPLOAD --}}

            <div class="text-center mb-4">

                <h5 class="mb-3">My Profile Picture</h5>

                @if($student->profile_picture)

                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($student->profile_picture, now()->addMinutes(30)) }}"
                        alt="Profile Picture"
                        class="rounded-circle border shadow mb-3"
                        width="150"
                        height="150"
                        style="object-fit: cover;"
                    >

                @else

                    <div
                        class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                        style="width:150px; height:150px; font-size:45px;"
                    >
                        {{ strtoupper(substr($student->name, 0, 1)) }}
                    </div>

                    <p class="text-muted">
                        No profile picture uploaded yet.
                    </p>

                @endif

                <form
                    action="{{ route('student.profile.photo') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="mx-auto"
                    style="max-width:400px;"
                >

                    @csrf

                    <input
                        type="file"
                        name="profile_picture"
                        class="form-control mb-3"
                        accept=".jpg,.jpeg,.png,.webp"
                        required
                    >

                    <button type="submit" class="btn btn-primary">
                        Upload Profile Picture
                    </button>

                </form>

                <small class="text-muted d-block mt-2">
                    Allowed: JPG, JPEG, PNG, WEBP. Maximum size: 100 MB.
                </small>

            </div>

            <hr>

            <h5>Student Panel</h5>
            <p>You are successfully logged in.</p>

            <div class="row g-3 mt-2">

                {{-- Find Jobs --}}

                <div class="col-md-6 col-lg-3">
                    <div class="card bg-primary text-white h-100">
                        <div class="card-body">
                            <h5>Find Jobs</h5>
                            <p>Explore available jobs.</p>

                            <a href="{{ route('jobs.index') }}"
                               class="btn btn-light btn-sm">
                                Browse Jobs
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Find Internships --}}

                <div class="col-md-6 col-lg-3">
                    <div class="card bg-success text-white h-100">
                        <div class="card-body">
                            <h5>Find Internships</h5>
                            <p>Explore internship opportunities.</p>

                            <a href="{{ route('jobs.internships') }}"
                               class="btn btn-light btn-sm">
                                Browse Internships
                            </a>
                        </div>
                    </div>
                </div>

                {{-- My Profile --}}

                <div class="col-md-6 col-lg-3">
                    <div class="card bg-info text-white h-100">
                        <div class="card-body">
                            <h5>My Profile</h5>
                            <p>View and update your student profile.</p>

                            <a href="{{ route('student.profile') }}"
                               class="btn btn-light btn-sm">
                                View Profile
                            </a>
                        </div>
                    </div>
                </div>

                {{-- My Applications --}}

                <div class="col-md-6 col-lg-3">
                    <div class="card bg-dark text-white h-100">
                        <div class="card-body">
                            <h5>My Applications</h5>
                            <p>View your submitted applications and status.</p>

                            <a href="{{ route('student.my-applications') }}"
                               class="btn btn-light btn-sm">
                                View Applications
                            </a>
                        </div>
                    </div>
                </div>

                {{-- My Viva Invitations --}}

                <div class="col-md-6 col-lg-3">
                    <div class="card bg-success text-white h-100">
                        <div class="card-body">
                            <h5>My Viva Invitations</h5>
                            <p>View Offline and Online Viva invitations and attend your Online Viva.</p>

                            <a href="{{ route('student.vivas') }}"
                               class="btn btn-light btn-sm">
                                View Viva Invitations
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Messages --}}

                <div class="col-md-6 col-lg-3">
                    <div class="card bg-warning text-dark h-100">
                        <div class="card-body">
                            <h5>Messages</h5>
                            <p>Chat privately with companies you applied to.</p>

                            <a href="{{ route('student.messages') }}"
                               class="btn btn-dark btn-sm">
                                Open Messages
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Report a Company --}}

                <div class="col-md-6 col-lg-3">
                    <div class="card bg-danger text-white h-100">
                        <div class="card-body">
                            <h5>Report a Company</h5>
                            <p>Submit a complaint against a company for inappropriate behavior or other issues.</p>

                            <a href="{{ route('student.complaints.create') }}"
                               class="btn btn-light btn-sm">
                                Submit Complaint
                            </a>
                        </div>
                    </div>
                </div>

                {{-- My Complaints --}}

                <div class="col-md-6 col-lg-3">
                    <div class="card bg-secondary text-white h-100">
                        <div class="card-body">
                            <h5>My Complaints</h5>
                            <p>View your submitted complaints and Admin responses.</p>

                            <a href="{{ route('student.complaints.index') }}"
                               class="btn btn-light btn-sm">
                                View Complaints
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Admin Messages & Warnings --}}

                <div class="col-md-6 col-lg-3">
                    <div class="card bg-danger text-white h-100">
                        <div class="card-body">
                            <h5>Admin Messages & Warnings</h5>
                            <p>View important messages and warnings sent by Admin.</p>

                            <a href="{{ route('student.admin-messages') }}"
                               class="btn btn-light btn-sm">
                                View Admin Messages
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Manage Recovery PIN --}}

                <div class="col-md-6 col-lg-3">
                    <div class="card bg-warning text-dark h-100">
                        <div class="card-body">
                            <h5>Manage Recovery PIN</h5>
                            <p>Set or change your 6-digit Recovery PIN for password recovery.</p>

                            <a href="{{ route('student.recovery-pin.edit') }}"
                               class="btn btn-dark btn-sm">
                                Manage Recovery PIN
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>

</body>
</html>
