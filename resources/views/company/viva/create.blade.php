<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Send Viva Invitation</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="{{ route('company.dashboard') }}" class="navbar-brand">
            Job & Internship Portal
        </a>

        <a href="{{ route('company.applications') }}" class="btn btn-outline-light btn-sm">
            Back to Applications
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Send Viva Invitation</h4>
                </div>

                <div class="card-body p-4">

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

                    <!-- Student Information -->

                    <h5 class="mb-3">Applicant Information</h5>

                    <div class="bg-light border rounded p-3 mb-4">

                        <p>
                            <strong>Student Name:</strong>
                            {{ $application->student->name ?? 'N/A' }}
                        </p>

                        <p>
                            <strong>Job Title:</strong>
                            {{ $application->job->title ?? 'N/A' }}
                        </p>

                        <p class="mb-0">
                            <strong>Application Status:</strong>

                            <span class="badge bg-success">
                                {{ $application->status }}
                            </span>
                        </p>

                    </div>


                    <!-- Viva Invitation Form -->

                    <form
                        action="{{ route('company.viva.store', $application->id) }}"
                        method="POST"
                    >

                        @csrf

                        <!-- Viva Type -->

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Viva Type
                            </label>

                            <select
                                name="viva_type"
                                id="viva_type"
                                class="form-select"
                                required
                            >

                                <option value="">Select Viva Type</option>

                                <option value="Offline"
                                    {{ old('viva_type', $invitation->viva_type ?? '') == 'Offline' ? 'selected' : '' }}>
                                    Offline Viva
                                </option>

                                <option value="Online"
                                    {{ old('viva_type', $invitation->viva_type ?? '') == 'Online' ? 'selected' : '' }}>
                                    Online Viva
                                </option>

                            </select>

                        </div>


                        <!-- Viva Date -->

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Viva Date
                            </label>

                            <input
                                type="date"
                                name="viva_date"
                                class="form-control"
                                min="{{ date('Y-m-d') }}"
                                value="{{ old('viva_date', $invitation && $invitation->viva_date ? $invitation->viva_date->format('Y-m-d') : '') }}"
                                required
                            >

                        </div>


                        <!-- Viva Time -->

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Viva Time
                            </label>

                            <input
                                type="time"
                                name="viva_time"
                                class="form-control"
                                value="{{ old('viva_time', $invitation->viva_time ?? '') }}"
                                required
                            >

                        </div>


                        <!-- Offline Location -->

                        <div class="mb-3" id="location_section">

                            <label class="form-label fw-bold">
                                Viva Location
                            </label>

                            <textarea
                                name="location"
                                id="location"
                                class="form-control"
                                rows="3"
                                placeholder="Enter office address or interview location"
                            >{{ old('location', $invitation->location ?? '') }}</textarea>

                        </div>


                        <!-- Instructions -->

                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Additional Instructions
                            </label>

                            <textarea
                                name="instructions"
                                class="form-control"
                                rows="4"
                                placeholder="Enter instructions for the student"
                            >{{ old('instructions', $invitation->instructions ?? '') }}</textarea>

                        </div>


                        <!-- Online Viva Information -->

                        <div id="online_information" class="alert alert-info">

                            <h6 class="fw-bold">
                                Online Viva Information
                            </h6>

                            <p class="mb-1">
                                Total Questions: 10
                            </p>

                            <p class="mb-1">
                                Duration: 15 Minutes
                            </p>

                            <p class="mb-0">
                                Questions will be randomly selected from the Corporate Interview Question Bank.
                            </p>

                        </div>


                        <!-- Submit Button -->

                        <div class="d-grid mt-4">

                            <button type="submit" class="btn btn-primary btn-lg">
                                Send Viva Invitation
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>


<script>

    const vivaType = document.getElementById('viva_type');

    const locationSection = document.getElementById('location_section');

    const locationInput = document.getElementById('location');

    const onlineInformation = document.getElementById('online_information');


    function updateVivaForm() {

        if (vivaType.value === 'Offline') {

            locationSection.style.display = 'block';

            locationInput.required = true;

            onlineInformation.style.display = 'none';

        } else if (vivaType.value === 'Online') {

            locationSection.style.display = 'none';

            locationInput.required = false;

            onlineInformation.style.display = 'block';

        } else {

            locationSection.style.display = 'none';

            locationInput.required = false;

            onlineInformation.style.display = 'none';

        }

    }


    vivaType.addEventListener('change', updateVivaForm);

    updateVivaForm();

</script>

</body>
</html>
