@extends('user.includes.main')

@push('title')
    <title>{{ $course_detail->c_name }} | Course Detail</title>
@endpush

@section('content')

<!-- Course Header -->
<div class="container-fluid bg-light p-5">
    <h1 class="text-center text-secondary">
        <i class="fa-solid fa-layer-group"></i> {{ $course_detail->c_name }}
    </h1>
</div>

<!-- Course Info -->
<section class="my-5">
    <div class="container">
        <div class="row">
            <!-- Image -->
            <div class="col-lg-4">
                <img src="{{ asset('storage/' . $course_detail->c_image) }}" class="rounded img-fluid" alt="{{ $course_detail->c_name }}"><br><br>
                <p>{{ $course_detail->c_description }}</p>
            </div>

            <!-- Details -->
            <div class="col-lg-8">
                <h2>{{ $course_detail->c_name }}</h2>
                <p><strong>Trainer:</strong> {{ $course_detail->c_t_name }}</p>
                <p><strong>Duration:</strong> {{ $course_detail->c_duration }}</p>
                <p><strong>price:</strong> {{ $course_detail->c_price }}</p>
                <p>{{ $course_detail->c_description }}</p><br><br>
                <a href="{{ url('enroll-login/' . $course_detail->c_id) }}" class="btn btn-primary">Enroll</a>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background:#f9fbff;">
    <div class="container">
        <h3 class="fw-bold text-center mb-5">Popular Courses</h3>

        <div class="row">
            @foreach($popular as $course)
            <div class="col-md-3 mb-4"> <!-- 4 per row -->
                <div class="card course-card border-0 shadow-sm h-100">
                    
                    <!-- Image container -->
                    <div class="position-relative" style="overflow:hidden; height:220px;">
                        <img src="{{ asset('storage/'.$course->c_image) }}" 
                             class="card-img-top w-100 h-100" 
                             style="object-fit:cover;" 
                             alt="{{ $course->c_name }}">
                        <span class="badge bg-primary position-absolute top-0 end-0 m-2">₹ {{$course->c_price}}</span>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold mb-1">{{ $course->c_name }}</h5>
                        <p class="text-muted small mb-2">Trainer: {{ $course->c_t_name }}</p>
                        <p class="card-text flex-grow-1">{{ Str::limit($course->c_description, 50) }}</p>
                        <p class="text-muted small">Duration: {{ $course->c_duration }}</p>
                        <a href="{{ route('user.detail', $course->c_id) }}" class="btn btn-primary btn-sm w-100 mt-auto">View Course</a>
                    </div>

                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection