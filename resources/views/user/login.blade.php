<!-- Student-enroll login -->

@extends('user.layouts.main')
@push('title')
<title>Login</title>
@endpush

@section('content')

<section>
    <div class="container position-absolute top-50 start-50 translate-middle">
        <div class="row">
            <div class="col-lg-10">
                <div class="row">
                    @if(session('msg'))
                    <div class="alert alert-success">
                        {{ session('msg') }}
                    </div>
                    @endif
                    <div class="col-lg-6">
                        <img src="{{asset('assets/student/student.png')}}" class="img-fluid">
                    </div>

                    <div class="col-lg-6 mt-5 p-5">
                        <form method="POST" action="{{url('login-user')}}">
                            @csrf

                            <div class="mb-3">
                                <label>Phone Number</label>
                                <input type="text" name="phone" class="form-control" required>
                                 @error('phone')
                                    <div class="text-danger">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                                 @error('password')
                                    <div class="text-danger">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <button type="submit" class="btn btn-primary w-100 btn-lg">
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
                                Don't Have Account ?
                                <a href="{{url('user/register')}}">Register</a>
                            </div>


                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection