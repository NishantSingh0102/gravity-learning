@extends('student.layouts.main')
@push('title')
<title>Student - Login</title>
@endpush
@section('content')

<section>
    <div class="container position-absolute top-50 start-50 translate-middle">
        <div class="row">
            <div class="col-lg-10">
                <div class="row">
                    <!-- Register Img -->
                    <div class="col-lg-6">
                        <div>
                            <img src="{{ asset('assets/student/student.png') }}" class="rounded-7 img-fluid">
                        </div>
                    </div>
                    <!-- Display session message -->
                       

                    <!-- Login Form -->
                    <div class="col-lg-6 mt-5 p-5">
                         @if(session('msg'))
                            <div class="alert alert-success">{{ session('msg') }}</div>
                        @endif

                        <form method="POST" action="{{ url('student-login') }}">
                            @csrf
                            <div class="row">

                                <!-- Phone Number -->
                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" value="{{ old('phone') }}" name="phone" class="form-control" placeholder="+91">
                                    @error('phone')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" value="{{ old('password') }}" name="password" class="form-control" placeholder="******">
                                    @error('password')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <button type="submit" target="_blank" class="btn btn-primary w-100 btn-lg">
                                            Login
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <a href="{{ url('/') }}" class="btn btn-secondary w-100 btn-lg">
                                            Back
                                        </a>
                                    </div>
                                </div>

                                <div class="text-center mt-3">
                                    Don't have a course? <a href="{{ url('user/course') }}">Register</a>
                                </div>
                            </div>                           
                        </form>                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection