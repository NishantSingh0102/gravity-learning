@extends('student.includes.main')
@push('title')
<title>My Assignments</title>
@endpush

@section('content')

<main class="p-4">
    <div class="container-fluid">

        <h3 class="mb-4">My Assignments</h3>

        @if(session('msg'))
            <div class="alert alert-success">
                {{ session('msg') }}
            </div>
        @endif

        @if($assignments->count() > 0)
            <div class="row">

                <!-- Sidebar / Assignment List -->
                <div class="col-md-3 mb-4">
                    <div class="list-group" id="assignmentList" role="tablist">
                        @foreach($assignments as $index => $assignment)
                            <a class="list-group-item list-group-item-action @if($index == 0) active @endif"
                               id="assignment{{ $index }}-tab"
                               data-bs-toggle="list"
                               href="#assignment{{ $index }}"
                               role="tab">
                               {{ $assignment->a_title }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Assignment Content -->
                <div class="col-md-9">
                    <div class="tab-content" id="assignmentContent">

                        @foreach($assignments as $index => $assignment)

                        <div class="tab-pane fade @if($index == 0) show active @endif"
                             id="assignment{{ $index }}"
                             role="tabpanel">

                            <div class="card shadow-sm border-0 mb-3">
                                <div class="card-body">

                                    <p><strong>Course:</strong> {{ $assignment->course->c_name ?? 'N/A' }}</p>
                                    <p><strong>Due Date:</strong> {{ $assignment->a_d_date }}</p>
                                    <p><strong>Total Marks:</strong> {{ $assignment->a_t_mark }}</p>

                                    <!-- Assignment File -->
                                    @if($assignment->a_file)
                                        <p>
                                            <strong>Assignment File:</strong>
                                            <a href="{{ asset('storage/'.$assignment->a_file) }}"
                                               target="_blank"
                                               class="text-decoration-underline">
                                                View / Download
                                            </a>
                                        </p>
                                    @else
                                        <p><strong>Assignment File:</strong> Not uploaded yet</p>
                                    @endif

                                    <p><strong>Description:</strong> {{ $assignment->a_description }}</p>

                                    <hr>

                                    <!-- Assignment Submission Form -->
                                    {{-- <form action="{{ url('student/submit-assignment') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="a_id" value="{{ $assignment->a_id }}">
                                            <div class="mb-3">
                                                    <label class="form-label">
                                                        Upload Your Solution (PDF/JPG/PNG)
                                                    </label>

                                                <input type="file" name="as_file" class="form-control" required>
                                                    @error('as_file')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                            </div>

                                            <button type="submit" class="btn btn-primary">
                                                Submit Assignment
                                            </button>

                                    </form> --}}

                                    @php
                                        $submission = $assignment->submissions->first();
                                    @endphp

                                    <form action="{{ route('assignment.submit') }}" method="POST" enctype="multipart/form-data">
                                        @csrf

                                        <input type="hidden" name="a_id" value="{{ $assignment->a_id }}">

                                        <div class="mb-3">
                                            <label class="form-label">Upload Assignment</label>
                                            <input type="file" name="file" class="form-control" required>
                                        </div>

                                        @if($submission)

                                            @if($submission->status == 'deleted')
                                                <div class="alert alert-danger">
                                                    Your assignment was removed by admin. Please resubmit.
                                                </div>
                                            @endif

                                            <button type="submit" class="btn btn-warning">
                                                Resubmit Assignment
                                            </button>

                                        @else

                                            <button type="submit" class="btn btn-primary">
                                                Submit Assignment
                                            </button>

                                        @endif

                                    </form>
            

                                </div>
                            </div>

                        </div>

                        @endforeach

                    </div>
                </div>

            </div>

        @else
            <p class="text-muted">No assignments available for your enrolled courses yet.</p>
        @endif

    </div>

    
</main>

@endsection