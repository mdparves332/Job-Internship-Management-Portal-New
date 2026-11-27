<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white text-center">
                    <h3>Student Registration</h3>
                    <p class="mb-0">Job & Internship Management Portal</p>
                </div>

                <div class="card-body p-4">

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

                    <form action="{{ route('student.register.store') }}" method="POST">
                        @csrf

                        <input type="text" name="name" class="form-control mb-3"
                               placeholder="Full Name" value="{{ old('name') }}" required>

                        <input type="email" name="email" class="form-control mb-3"
                               placeholder="Email" value="{{ old('email') }}" required>

                        <input type="tel" name="phone" class="form-control mb-3"
                               placeholder="Phone Number" value="{{ old('phone') }}">

                        <input type="text" name="university" class="form-control mb-3"
                               placeholder="University Name" value="{{ old('university') }}">

                        <input type="text" name="department" class="form-control mb-3"
                               placeholder="Department" value="{{ old('department') }}">

                        <input type="text" name="student_id" class="form-control mb-3"
                               placeholder="Student ID" value="{{ old('student_id') }}">

                        <input type="number" name="age" class="form-control mb-3"
                               placeholder="Age" min="13" max="100" value="{{ old('age') }}">

                        <select name="gender" class="form-select mb-3">
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>

                        <select name="blood_group" class="form-select mb-3">
                            <option value="">Select Blood Group</option>
                            <option>A+</option>
                            <option>A-</option>
                            <option>B+</option>
                            <option>B-</option>
                            <option>AB+</option>
                            <option>AB-</option>
                            <option>O+</option>
                            <option>O-</option>
                        </select>

                        <hr>

                        <h5 class="text-primary mb-3">Account Security</h5>

                        <input type="password" name="password" class="form-control mb-3"
                               placeholder="Password (Minimum 8 Characters)" required>

                        <input type="password" name="password_confirmation" class="form-control mb-3"
                               placeholder="Confirm Password" required>

                        <div class="alert alert-info">
                            <strong>Important:</strong>
                            Set a 6-digit Recovery PIN.
                            You will need this PIN if you forget your password.
                            Keep it private.
                        </div>

                        <input type="password"
                               name="recovery_pin"
                               class="form-control mb-3"
                               placeholder="Recovery PIN (6 Digits)"
                               inputmode="numeric"
                               pattern="[0-9]{6}"
                               maxlength="6"
                               minlength="6"
                               required>

                        <input type="password"
                               name="recovery_pin_confirmation"
                               class="form-control mb-3"
                               placeholder="Confirm Recovery PIN"
                               inputmode="numeric"
                               pattern="[0-9]{6}"
                               maxlength="6"
                               minlength="6"
                               required>

                        <button type="submit" class="btn btn-primary w-100">
                            Register
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
