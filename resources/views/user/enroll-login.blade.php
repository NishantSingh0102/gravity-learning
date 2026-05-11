@extends('user.layouts.main')

@push('title')
<title>Enroll & Payment</title>
@endpush

@section('content')

<section class="vh-100" style="background-color: #f0f2f5;">
    <div class="container h-100 d-flex align-items-center justify-content-center">
        <div class="card shadow-lg border-0 w-100" style="max-width: 1000px;">
            <div class="row g-0">

                <!-- Left Panel -->
                <div class="col-lg-6 d-flex flex-column justify-content-center align-items-center p-4 bg-light text-center">
                    @if($course_detail->c_image)
                        <img src="{{ asset('storage/' . $course_detail->c_image) }}" 
                             class="img-fluid rounded mb-4 course-image" 
                             alt="{{ $course_detail->c_name }}">
                    @else
                        <img src="{{ asset('assets/default-course.png') }}" 
                             class="img-fluid rounded mb-4 course-image" 
                             alt="Default Course Image">
                    @endif

                    <h2 class="fw-bold">{{ $course_detail->c_name }}</h2>
                    <p class="mb-2">Price: <strong>₹{{ $course_detail->c_price }}</strong></p>
                    <p class="text-muted small">Get lifetime access and start learning today!</p>
                </div>

                <!-- Right Panel: Form + QR -->
                <div class="col-lg-6 p-5">
                    <h4 class="mb-4">Student Login & Enroll</h4>

                    <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="font-size:14px; padding:5px 10px;">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Error Message -->
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="font-size:14px; padding:5px 10px;">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                    <form method="POST" action="{{ route('create-student', $course_detail->c_id) }}">
                        @csrf
                        @if(Session::has('success'))
                            <div class="alert alert-success">
                                {{ Session::get('success') }}
                            </div>
                        @endif

                        <input type="hidden" name="c_id" value="{{ $course_detail->c_id }}">

                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="student_name" value="{{ old('student_name',$user->name) }}" class="form-control">
                            @error('student_name')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="text" name="student_phone" value="{{ old('student_phone',$user->phone) }}" class="form-control">
                            @error('student_phone')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="student_email" value="{{ old('student_email',$user->email) }}" class="form-control">
                            @error('student_email')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>

                        <!-- Hidden QR data -->
                        <input type="hidden" name="qrData" 
                               value="UPI Payment for {{ $course_detail->c_name }} - {{$course_detail->c_price}} INR">

                        <div class="mb-3">
                            <label>Payment ID</label>
                            <input type="text" name="student_payment_id" value="{{ old('student_payment_id') }}" class="form-control" placeholder="Payment ID">
                            @error('student_payment_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="text" name="student_password" class="form-control">
                            @error('student_password')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="row g-2 mt-3">
    <!-- Pay (QR) -->
    <div class="col-6">
        <button type="submit" 
                formaction="{{ route('generate-qr-code') }}" 
                name="action" value="pay"
                class="btn btn-success w-100 btn-lg" 
                formnovalidate>
            Pay ₹{{ $course_detail->c_price }}
        </button>
    </div>

  <!-- Submit (Enroll) -->
<div class="col-6">
  <button type="submit" name="action" value="submit" class="btn btn-primary w-100 btn-lg">
        Submit
    </button>
</div>

                        <!-- Back Full Width -->
                        <div class="mt-2">
                            <a href="{{ url('/') }}" class="btn btn-secondary w-100 btn-lg">Back</a>
                        </div>

                        <!-- Display QR -->
                        @if (Session::has('qrCode'))    
                            <div class="mt-4 text-center">
                                <h5 class="mb-3">Scan & Pay</h5>
                                {!! Session::get('qrCode') !!}
                            </div>
                        @endif
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
.course-image {
    max-width: 80%;
    max-height: 300px;
    object-fit: cover;
    margin: 0 auto;
}
@media (max-width: 991px) {
    .course-image {
        max-width: 60%;
        max-height: 200px;
    }
}
</style>
@endpush