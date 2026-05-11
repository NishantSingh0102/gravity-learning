@extends('student.includes.main')
@push('title')
<title>My Certificates</title>
@endpush
@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">My Certificates</h2>
        <span class="text-muted">Student: <strong>{{ $student->student_name }}</strong></span>
    </div>

    @if($certificates->count() > 0)
        <div class="row row-cols-1 row-cols-md-2 g-4">
            @foreach($certificates as $certificate)
                <div class="col">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <h5 class="card-title">{{ $certificate->course->c_name }}</h5>
                            <p class="card-text text-muted mb-3">
                                Certificate issued on: <strong>{{ $certificate->created_at->format('d M, Y') }}</strong>
                            </p>
                            <a href="{{ url('/certificate/download/'.$certificate->cert_id) }}" target="_blank" class="btn btn-primary mt-auto">
                                <i class="bi bi-download"></i> Download
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            No certificates available for your enrolled courses yet.
        </div>
    @endif

</div>

@endsection