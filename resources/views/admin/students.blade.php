<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Students</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand">
            Admin Panel
        </a>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm">
            Dashboard
        </a>
    </div>
</nav>

<div class="container mt-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Student Management</h2>
        <span class="badge bg-primary fs-6">
            Total Students: {{ $students->count() }}
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Search Student -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <input
                type="text"
                id="studentSearch"
                class="form-control"
                placeholder="Search by Name, Email, Phone or Student ID..."
            >
        </div>
    </div>

    <!-- Students Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">All Registered Students</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle text-center" id="studentsTable">

                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>University</th>
                        <th>Department</th>
                        <th>Student ID</th>
                        <th>CV</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($students as $student)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if($student->profile_picture)
                                    <img
                                        src="{{ asset('storage/'.$student->profile_picture) }}"
                                        width="50"
                                        height="50"
                                        class="rounded-circle"
                                        style="object-fit: cover;"
                                        alt="Student Photo"
                                    >
                                @else
                                    <span class="text-muted">No Photo</span>
                                @endif
                            </td>

                            <td>{{ $student->name }}</td>

                            <td>{{ $student->email }}</td>

                            <td>{{ $student->phone }}</td>

                            <td>{{ $student->university }}</td>

                            <td>{{ $student->department }}</td>

                            <td>{{ $student->student_id }}</td>

                            <td>
                                @if($student->cv)
                                    <span class="badge bg-success">Uploaded</span>
                                @else
                                    <span class="badge bg-secondary">No CV</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    <button
                                        type="button"
                                        class="btn btn-info btn-sm text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#studentModal{{ $student->id }}"
                                    >
                                        View
                                    </button>

                                    <form
                                        action="{{ route('admin.students.delete', $student->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this student? This action cannot be undone.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                        <!-- Student Details Modal -->
                        <div class="modal fade" id="studentModal{{ $student->id }}" tabindex="-1">

                            <div class="modal-dialog modal-dialog-centered">

                                <div class="modal-content">

                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Student Details</h5>

                                        <button
                                            type="button"
                                            class="btn-close btn-close-white"
                                            data-bs-dismiss="modal">
                                        </button>
                                    </div>

                                    <div class="modal-body text-start">

                                        @if($student->profile_picture)
                                            <div class="text-center mb-3">
                                                <img
                                                    src="{{ asset('storage/'.$student->profile_picture) }}"
                                                    width="100"
                                                    height="100"
                                                    class="rounded-circle"
                                                    style="object-fit: cover;"
                                                    alt="Student Photo"
                                                >
                                            </div>
                                        @endif

                                        <p><strong>Name:</strong> {{ $student->name }}</p>
                                        <p><strong>Email:</strong> {{ $student->email }}</p>
                                        <p><strong>Phone:</strong> {{ $student->phone }}</p>
                                        <p><strong>University:</strong> {{ $student->university }}</p>
                                        <p><strong>Department:</strong> {{ $student->department }}</p>
                                        <p><strong>Student ID:</strong> {{ $student->student_id }}</p>
                                        <p><strong>Age:</strong> {{ $student->age }}</p>
                                        <p><strong>Gender:</strong> {{ $student->gender }}</p>
                                        <p><strong>Blood Group:</strong> {{ $student->blood_group }}</p>

                                        @if($student->cv)
                                            <a
                                                href="{{ route('student.profile') }}"
                                                class="btn btn-outline-primary btn-sm"
                                            >
                                                CV Uploaded
                                            </a>
                                        @else
                                            <p class="text-muted">No CV uploaded.</p>
                                        @endif

                                    </div>

                                    <div class="modal-footer">
                                        <button
                                            type="button"
                                            class="btn btn-secondary"
                                            data-bs-dismiss="modal">
                                            Close
                                        </button>
                                    </div>

                                </div>

                            </div>

                        </div>

                    @empty

                        <tr>
                            <td colspan="10" class="text-center text-muted">
                                No students registered yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.getElementById('studentSearch').addEventListener('keyup', function () {

        let searchValue = this.value.toLowerCase();

        let rows = document.querySelectorAll('#studentsTable tbody tr');

        rows.forEach(function (row) {

            let rowText = row.innerText.toLowerCase();

            row.style.display = rowText.includes(searchValue) ? '' : 'none';

        });

    });
</script>

</body>
</html>
