<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Warning & Messages</title>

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

<div class="container py-5">

    <h3 class="mb-4">Warning & Message Management</h3>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- Send Message Form --}}
    <div class="card shadow-sm mb-5">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Send Warning / Message</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.messages.store') }}" method="POST">

                @csrf

                {{-- Recipient Type --}}
                <div class="mb-3">

                    <label class="form-label">Select Recipient Type</label>

                    <select name="recipient_type"
                            id="recipient_type"
                            class="form-select"
                            required>

                        <option value="">-- Select Type --</option>

                        <option value="Student"
                            {{ old('recipient_type') == 'Student' ? 'selected' : '' }}>
                            Student
                        </option>

                        <option value="Company"
                            {{ old('recipient_type') == 'Company' ? 'selected' : '' }}>
                            Company
                        </option>

                    </select>

                </div>


                {{-- Student List --}}
                <div class="mb-3" id="student_box" style="display:none;">

                    <label class="form-label">Select Student</label>

                    <select name="recipient_id" id="student_id" class="form-select">

                        <option value="">-- Select Student --</option>

                        @foreach($students as $student)

                            <option value="{{ $student->id }}"
                                {{ old('recipient_id') == $student->id && old('recipient_type') == 'Student' ? 'selected' : '' }}>
                                {{ $student->name }} ({{ $student->email }})
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Company List --}}
                <div class="mb-3" id="company_box" style="display:none;">

                    <label class="form-label">Select Company</label>

                    <select name="recipient_id" id="company_id" class="form-select">

                        <option value="">-- Select Company --</option>

                        @foreach($companies as $company)

                            <option value="{{ $company->id }}"
                                {{ old('recipient_id') == $company->id && old('recipient_type') == 'Company' ? 'selected' : '' }}>
                                {{ $company->company_name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Message Type --}}
                <div class="mb-3">

                    <label class="form-label">Message Type</label>

                    <select name="message_type" class="form-select" required>

                        <option value="">-- Select Message Type --</option>

                        <option value="Message"
                            {{ old('message_type') == 'Message' ? 'selected' : '' }}>
                            General Message
                        </option>

                        <option value="Warning"
                            {{ old('message_type') == 'Warning' ? 'selected' : '' }}>
                            Warning
                        </option>

                    </select>

                </div>


                {{-- Subject --}}
                <div class="mb-3">

                    <label class="form-label">Subject</label>

                    <input type="text"
                           name="subject"
                           class="form-control"
                           value="{{ old('subject') }}"
                           placeholder="Enter message subject"
                           required>

                </div>


                {{-- Message --}}
                <div class="mb-3">

                    <label class="form-label">Message Details</label>

                    <textarea name="message"
                              class="form-control"
                              rows="5"
                              placeholder="Write your message here..."
                              required>{{ old('message') }}</textarea>

                </div>


                <button type="submit" class="btn btn-primary">
                    Send Message
                </button>

            </form>

        </div>

    </div>


    {{-- Message History --}}
    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Sent Message History</h5>
        </div>

        <div class="card-body">

            @if($messages->count() > 0)

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>SL</th>
                                <th>Recipient</th>
                                <th>Type</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Read Status</th>
                                <th>Date</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($messages as $index => $msg)

                                <tr>

                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <strong>{{ $msg->recipient_name }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $msg->recipient_type }}
                                        </small>
                                    </td>

                                    <td>

                                        @if($msg->message_type == 'Warning')

                                            <span class="badge bg-danger">
                                                Warning
                                            </span>

                                        @else

                                            <span class="badge bg-primary">
                                                Message
                                            </span>

                                        @endif

                                    </td>

                                    <td>{{ $msg->subject }}</td>

                                    <td>{{ $msg->message }}</td>

                                    <td>

                                        @if($msg->is_read)
                                            <span class="badge bg-success">
                                                Read
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                Unread
                                            </span>
                                        @endif

                                    </td>

                                    <td>
                                        {{ $msg->created_at->format('d M Y, h:i A') }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="alert alert-info mb-0">
                    No messages have been sent yet.
                </div>

            @endif

        </div>

    </div>

</div>


{{-- Recipient Selection JavaScript --}}
<script>

    const recipientType = document.getElementById('recipient_type');

    const studentBox = document.getElementById('student_box');
    const companyBox = document.getElementById('company_box');

    const studentId = document.getElementById('student_id');
    const companyId = document.getElementById('company_id');


    function updateRecipientFields() {

        studentBox.style.display = 'none';
        companyBox.style.display = 'none';

        studentId.disabled = true;
        studentId.required = false;

        companyId.disabled = true;
        companyId.required = false;

        if (recipientType.value === 'Student') {

            studentBox.style.display = 'block';

            studentId.disabled = false;
            studentId.required = true;

        } else if (recipientType.value === 'Company') {

            companyBox.style.display = 'block';

            companyId.disabled = false;
            companyId.required = true;

        }

    }


    recipientType.addEventListener('change', updateRecipientFields);

    updateRecipientFields();

</script>

</body>
</html>
