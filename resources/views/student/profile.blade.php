<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Student Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('student.dashboard') }}">
            Job & Internship Portal
        </a>

        <a href="{{ route('student.dashboard') }}" class="btn btn-outline-light btn-sm">
            Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">

    {{-- SUCCESS AND ERROR MESSAGES --}}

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
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- PROFILE PICTURE CARD --}}

    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Profile Picture</h4>
        </div>

        <div class="card-body text-center">

            @if($student->profile_picture)

                <img
                    src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($student->profile_picture, now()->addMinutes(30)) }}"
                    alt="Student Profile Picture"
                    class="rounded-circle border shadow-sm mb-3"
                    width="160"
                    height="160"
                    style="object-fit: cover;"
                >

            @else

                <div
                    class="rounded-circle bg-light border d-inline-flex align-items-center justify-content-center mb-3"
                    style="width:160px; height:160px;"
                >
                    <span class="text-muted">No Photo</span>
                </div>

            @endif

            <form
                action="{{ route('student.profile.photo') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                <div class="mb-3">

                    <input
                        type="file"
                        name="profile_picture"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                        required
                    >

                    <small class="text-muted">
                        Allowed: JPG, JPEG, PNG, WEBP. Maximum size: 100MB.
                    </small>

                </div>

                <button type="submit" class="btn btn-primary">
                    Upload Profile Picture
                </button>

            </form>

        </div>
    </div>


    {{-- STUDENT PROFILE CARD --}}

    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">My Student Profile</h4>
        </div>

        <div class="card-body">

            <form
                action="{{ route('student.profile.update') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')

                <h5 class="text-primary mb-3">Personal Information</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $student->name) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', $student->email) }}"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone', $student->phone) }}"
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">University</label>

                        <input
                            type="text"
                            name="university"
                            class="form-control"
                            value="{{ old('university', $student->university) }}"
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Department</label>

                        <input
                            type="text"
                            name="department"
                            class="form-control"
                            value="{{ old('department', $student->department) }}"
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Student ID</label>

                        <input
                            type="text"
                            name="student_id"
                            class="form-control"
                            value="{{ old('student_id', $student->student_id) }}"
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Age</label>

                        <input
                            type="number"
                            name="age"
                            class="form-control"
                            value="{{ old('age', $student->age) }}"
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>

                        <select name="gender" class="form-select">

                            <option value="">Select Gender</option>

                            <option value="Male"
                                {{ old('gender', $student->gender) == 'Male' ? 'selected' : '' }}>
                                Male
                            </option>

                            <option value="Female"
                                {{ old('gender', $student->gender) == 'Female' ? 'selected' : '' }}>
                                Female
                            </option>

                            <option value="Other"
                                {{ old('gender', $student->gender) == 'Other' ? 'selected' : '' }}>
                                Other
                            </option>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Blood Group</label>

                        <select name="blood_group" class="form-select">

                            <option value="">Select Blood Group</option>

                            @foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $group)

                                <option value="{{ $group }}"
                                    {{ old('blood_group', $student->blood_group) == $group ? 'selected' : '' }}>
                                    {{ $group }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                </div>

                <hr>

                {{-- CV / RESUME --}}

                <h5 class="text-primary mb-3">CV / Resume</h5>

                <div class="mb-3">

                    <label class="form-label">Upload New CV (PDF)</label>

                    <input
                        type="file"
                        name="cv"
                        class="form-control"
                        accept=".pdf"
                    >

                    <small class="text-muted">
                        Maximum file size: 5MB
                    </small>

                </div>

                @if($student->cv)

                    <div class="mb-3">

                        <p class="text-success">
                            Your CV has been uploaded.
                        </p>

                        <a
                            href="{{ route('student.cv.view') }}"
                            target="_blank"
                            class="btn btn-success btn-sm"
                        >
                            View CV
                        </a>

                    </div>

                @endif

                <hr>

                <button type="submit" class="btn btn-primary">
                    Update Profile
                </button>

                <a
                    href="{{ route('student.dashboard') }}"
                    class="btn btn-secondary"
                >
                    Back to Dashboard
                </a>

            </form>

        </div>
    </div>


    {{-- SEPARATE PASSWORD UPDATE CARD --}}

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h4 class="mb-0">Change Password</h4>
        </div>

        <div class="card-body">

            @if(session('password_success'))

                <div class="alert alert-success">
                    {{ session('password_success') }}
                </div>

            @endif

            <div class="alert alert-info">
                You can change your password here.
                Updating your profile does not require a password change.
            </div>

            <form
                action="{{ route('student.password.update') }}"
                method="POST"
            >

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-12 mb-3">

                        <label class="form-label">Current Password</label>

                        <div class="input-group">

                            <input
                                type="password"
                                name="current_password"
                                id="current_password"
                                class="form-control"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                onclick="togglePassword('current_password', this)"
                            >
                                Show
                            </button>

                        </div>
                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">New Password</label>

                        <div class="input-group">

                            <input
                                type="password"
                                name="new_password"
                                id="new_password"
                                class="form-control"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                onclick="togglePassword('new_password', this)"
                            >
                                Show
                            </button>

                        </div>

                        <small class="text-muted">
                            Minimum 8 characters.
                        </small>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Confirm New Password</label>

                        <div class="input-group">

                            <input
                                type="password"
                                name="new_password_confirmation"
                                id="new_password_confirmation"
                                class="form-control"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                onclick="togglePassword('new_password_confirmation', this)"
                            >
                                Show
                            </button>

                        </div>

                    </div>

                </div>

                <button type="submit" class="btn btn-warning">
                    Change Password
                </button>

            </form>

        </div>
    </div>

</div>


<script>

    function togglePassword(inputId, button) {

        const input = document.getElementById(inputId);

        if (input.type === 'password') {

            input.type = 'text';
            button.textContent = 'Hide';

        } else {

            input.type = 'password';
            button.textContent = 'Show';

        }
    }

</script>

</body>
</html>
