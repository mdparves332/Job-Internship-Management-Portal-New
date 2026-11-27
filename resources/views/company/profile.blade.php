<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Company Information</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('company.dashboard') }}">
            Job & Internship Portal
        </a>

        <a href="{{ route('company.dashboard') }}" class="btn btn-outline-light btn-sm">
            Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">

    <!-- COMPANY INFORMATION CARD -->
    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Company Information</h4>
        </div>

        <div class="card-body">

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

            <!-- COMPANY INFORMATION UPDATE FORM -->
            <form action="{{ route('company.profile.update') }}"
                  method="POST">

                @csrf
                @method('PUT')

                <h5 class="text-primary mb-3">Company Details</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Company Name</label>

                        <input type="text"
                               name="company_name"
                               class="form-control"
                               value="{{ old('company_name', $company->company_name) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $company->email) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>

                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="{{ old('phone', $company->phone) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Website</label>

                        <input type="url"
                               name="website"
                               class="form-control"
                               value="{{ old('website', $company->website) }}"
                               placeholder="https://example.com">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Company Location</label>

                        <input type="text"
                               name="location"
                               class="form-control"
                               value="{{ old('location', $company->location) }}">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Company Description</label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="5">{{ old('description', $company->description) }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Account Status</label>

                        <input type="text"
                               class="form-control"
                               value="{{ $company->status }}"
                               readonly>
                    </div>

                </div>

                <hr>

                <button type="submit" class="btn btn-primary">
                    Update Company Information
                </button>

                <a href="{{ route('company.dashboard') }}"
                   class="btn btn-secondary">
                    Back to Dashboard
                </a>

            </form>

        </div>
    </div>


    <!-- SEPARATE PASSWORD UPDATE CARD -->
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
                You can change your company account password here.
                Updating company information does not require a password change.
            </div>

            <!-- PASSWORD UPDATE FORM -->
            <form action="{{ route('company.password.update') }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">Current Password</label>

                    <div class="input-group">

                        <input type="password"
                               name="current_password"
                               id="company_current_password"
                               class="form-control"
                               autocomplete="current-password"
                               required>

                        <button type="button"
                                class="btn btn-outline-secondary"
                                onclick="togglePassword('company_current_password', this)">
                            Show
                        </button>

                    </div>
                </div>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">New Password</label>

                        <div class="input-group">

                            <input type="password"
                                   name="new_password"
                                   id="company_new_password"
                                   class="form-control"
                                   minlength="8"
                                   autocomplete="new-password"
                                   required>

                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePassword('company_new_password', this)">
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

                            <input type="password"
                                   name="new_password_confirmation"
                                   id="company_new_password_confirmation"
                                   class="form-control"
                                   minlength="8"
                                   autocomplete="new-password"
                                   required>

                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePassword('company_new_password_confirmation', this)">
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
