@extends('admin.includes.main')

@push('title')
<title>Student Assignments</title>
@endpush

@section('content')

    <main>
        <div class="container-fluid px-4 mt-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Student Assignments</h5>
                </div>

                @session('msg')
                    <div class="alert alert-success">{{session('msg')}}</div>
            @endsession

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatablesSimple" class="table table-bordered table-hover align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Student Name</th>
                                    <th>Course</th>
                                    <th>Assignment Title</th>
                                    <th>Submit Date</th>
                                    <th>File</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($submissions -> count() > 0)
                                @foreach($submissions as $submission)
                                <tr>
                                    <td>{{ $submission->as_id }}</td>
                                    <td>{{ $submission->student?->student_name ?? 'N/A' }}</td>
                                    <td>{{ $submission->assignment?->course?->c_name ?? 'N/A' }}</td>
                                    <td>{{ $submission->assignment?->a_title ?? 'N/A' }}</td>
                                    <td>{{ $submission->created_at }}</td>
                                    <td>
                                        <a href="{{ asset('storage/'.$submission->as_file) }}" target="_blank" class="btn btn-info btn-sm">
                                            View File
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.delete.submission',$submission->as_id) }}"class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this submission?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                                 @else
                                <tr>
                                    <td colspan="9" class="text-center text-primary fw-bold">
                                        No More Data Found
                                    </td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection