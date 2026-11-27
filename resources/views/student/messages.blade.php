<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Messages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a href="{{ route('student.dashboard') }}" class="navbar-brand">
            Job & Internship Portal
        </a>

        <a href="{{ route('student.dashboard') }}" class="btn btn-light btn-sm">
            Dashboard
        </a>
    </div>
</nav>

<div class="container mt-4">

    <h3 class="mb-3">Company Messages</h3>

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

        <!-- All Registered Companies -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">
                    Registered Companies
                </div>

                <div class="list-group list-group-flush">

                    @forelse($companies as $company)

                        <a href="{{ route('student.messages', $company->id) }}"
                           class="list-group-item list-group-item-action
                           {{ $selectedCompany && $selectedCompany->id == $company->id ? 'active' : '' }}">

                            <strong>
                                {{ $company->company_name }}
                            </strong>

                            <br>

                            <small>
                                Contact this company for job or internship information.
                            </small>

                        </a>

                    @empty

                        <div class="p-3 text-muted">
                            No registered companies available.
                        </div>

                    @endforelse

                </div>
            </div>
        </div>

        <!-- Chat Section -->
        <div class="col-md-8">

            <div class="card shadow-sm">

                @if($selectedCompany)

                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            Chat with {{ $selectedCompany->company_name }}
                        </h5>
                        <small>Company Information & Communication</small>
                    </div>

                    <div class="card-body"
                         style="height:400px; overflow-y:auto; background:#f8f9fa;">

                        @forelse($messages as $message)

                            <div class="mb-3 text-{{ $message->sender_type == 'Student' ? 'end' : 'start' }}">

                                <div class="d-inline-block p-3 rounded
                                    {{ $message->sender_type == 'Student' ? 'bg-primary text-white' : 'bg-white border' }}"
                                    style="max-width:80%;">

                                    <small class="d-block fw-bold">
                                        {{ $message->sender_type == 'Student' ? 'You' : 'Company' }}
                                    </small>

                                    {{ $message->message }}

                                    <small class="d-block mt-2
                                        {{ $message->sender_type == 'Student' ? 'text-white-50' : 'text-muted' }}">

                                        {{ $message->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}

                                    </small>

                                </div>

                            </div>

                        @empty

                            <div class="text-center text-muted mt-5">
                                No messages yet. Send your first message!
                            </div>

                        @endforelse

                    </div>

                    <div class="card-footer">

                        <form action="{{ route('student.messages.store', $selectedCompany->id) }}"
                              method="POST">

                            @csrf

                            <div class="input-group">

                                <textarea
                                    name="message"
                                    class="form-control"
                                    placeholder="Write your message..."
                                    rows="2"
                                    maxlength="5000"
                                    required></textarea>

                                <button type="submit" class="btn btn-primary">
                                    Send
                                </button>

                            </div>

                        </form>

                    </div>

                @else

                    <div class="card-body text-center py-5">
                        <h5>Select a Company</h5>
                        <p class="text-muted">
                            Select any registered company from the left side to start messaging.
                            You do not need to apply for a job first.
                        </p>
                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

</body>
</html>
