<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Company Messages</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="{{ route('company.dashboard') }}" class="navbar-brand">
            Job & Internship Portal
        </a>

        <a href="{{ route('company.dashboard') }}" class="btn btn-light btn-sm">
            Dashboard
        </a>
    </div>
</nav>

<div class="container mt-4">

    <h3 class="mb-3">Student Messages</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="row">

        <!-- Student Conversation List -->
        <div class="col-md-4 mb-3">

            <div class="card shadow-sm">

                <div class="card-header bg-dark text-white">
                    Students Who Messaged Your Company
                </div>

                <div class="list-group list-group-flush">

                    @forelse($students as $student)

                        <a href="{{ route('company.messages', $student->id) }}"
                           class="list-group-item list-group-item-action
                           {{ $selectedStudent && $selectedStudent->id == $student->id ? 'active' : '' }}">

                            <strong>
                                {{ $student->name }}
                            </strong>

                            <br>

                            <small>
                                Student
                            </small>

                        </a>

                    @empty

                        <div class="p-3 text-muted">
                            No student messages received yet.
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

        <!-- Chat Section -->
        <div class="col-md-8">

            <div class="card shadow-sm">

                @if($selectedStudent)

                    <div class="card-header bg-success text-white">

                        <h5 class="mb-0">
                            Chat with {{ $selectedStudent->name }}
                        </h5>

                        <small>
                            Student
                        </small>

                    </div>

                    <div class="card-body"
                         style="height:400px; overflow-y:auto; background:#f8f9fa;">

                        @forelse($messages as $message)

                            <div class="mb-3 text-{{ $message->sender_type == 'Company' ? 'end' : 'start' }}">

                                <div class="d-inline-block p-3 rounded
                                    {{ $message->sender_type == 'Company' ? 'bg-dark text-white' : 'bg-white border' }}"
                                    style="max-width:80%;">

                                    <small class="d-block fw-bold">
                                        {{ $message->sender_type == 'Company' ? 'You' : 'Student' }}
                                    </small>

                                    {{ $message->message }}

                                    <small class="d-block mt-2
                                        {{ $message->sender_type == 'Company' ? 'text-white-50' : 'text-muted' }}">

                                        {{ $message->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}

                                    </small>

                                </div>

                            </div>

                        @empty

                            <div class="text-center text-muted mt-5">
                                No messages yet.
                            </div>

                        @endforelse

                    </div>

                    <div class="card-footer">

                        <form action="{{ route('company.messages.store', $selectedStudent->id) }}"
                              method="POST">

                            @csrf

                            <div class="input-group">

                                <textarea
                                    name="message"
                                    class="form-control"
                                    placeholder="Write your reply..."
                                    rows="2"
                                    maxlength="5000"
                                    required></textarea>

                                <button type="submit" class="btn btn-dark">
                                    Reply
                                </button>

                            </div>

                        </form>

                    </div>

                @else

                    <div class="card-body text-center py-5">

                        <h5>Select a Student</h5>

                        <p class="text-muted">
                            Select a student from the left side to view messages and reply.
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

</body>
</html>
