@extends('user.includes.main')
@push('title')
<title>Course</title>
@endpush
@section('content')


      <section class="py-5" style="background:#f9fbff;">
        <div class="container">
            <h3 class="fw-bold text-center mb-5">ALL Courses</h3>
             
            <div class="row">
                <!-- 1 -->
               @foreach($courses as $course)
                <div class="col-md-4 mb-4">
                    
                    <div class="card course-card border-0 shadow-sm h-100">
                        <div class="position-relative">
                            <img src="{{asset('storage/'.$course->c_image)}}" class="card-img-top" style="height:220px; object-fit:cover;">
                            <span class="badge bg-primary position-absolute top-0 end-0 m-2"> ₹ {{$course -> c_price}} </span>
                        </div>
    
                        <div class="card-body">
                            <h5 class="fw-bold mb-1">{{$course -> c_name}}</h5>
                            <p class="text-muted small mb-2">Trainer : {{$course -> c_t_name}}</p>
                            <p class="text-muted small">Duration : {{$course -> c_duration}}</p>
                            <div class="mb-2 text-warning">★ ★ ★ ☆ ☆</div>
                            <a href="{{ route('user.detail', $course->c_id) }}" class="btn btn-primary btn-sm w-100">View Course</a>
                        </div>
                    </div>
                </div> 
               @endforeach
            </div>
        </div>
      </section>
@endsection