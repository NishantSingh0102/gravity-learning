@extends('student.includes.main')
@push('title')
<title>My Courses</title>
@endpush
@section('content')

<main class="p-4">
    <div class="container-fluid">
        <h3 class="mb-4">My Courses</h3>

        @if($courses->count() > 0)
            <div class="row">
                @foreach($courses as $course)
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card shadow-sm border-0 h-100">
                            <img src="{{ asset('storage/'.$course->c_image) }}" class="card-img-top course-img" alt="Course Image">
                            <div class="card-body">
                                <h5>{{ $course->c_name }}</h5>
                                <p>Trainer: {{ $course->c_t_name }}</p>
                                <p class="mb-1">Progress</p>
                                <div class="progress mb-3">
                                    <div class="progress-bar" style="width:60%">60%</div>
                                </div>
                                <a href="{{ url('student/resume/'.$course->c_id) }}" class="btn btn-dark btn-sm w-100">
                                    Resume Learning
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p>No courses enrolled yet.</p>
        @endif

    </div>
</main>

@endsection