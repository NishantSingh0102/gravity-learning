@extends('user.layouts.main')
@push('title')
<title>Register</title>
@endpush

@section('content')

<section>
    <div class="container position-absolute top-50 start-50 translate-middle">
        <div class="row">
            <div class="col-lg-10">
                <div class="row">
                    <div class="col-lg-6 p-5">
                        <img src="{{asset('assets/student/student.png')}}" class="img-fluid">
                    </div>

                    <div class="col-lg-6">
                        <form method="POST" action="{{url('register-user')}}">
                            @csrf
                            @if(session('msg'))
                                <div class="alert alert-danger">
                                    {{ session('msg') }}
                                </div>
                            @endif
                            
                            <div class="mb-3">
                                <label>Name</label>
                            <input type="text" name="name" class="form-control " value="{{old('name')}}"  placeholder="Full Name">
                            @error('name')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{old('email')}}"  placeholder="Email">
                            @error('email')
                                <div class="text-danger">{{$message}}</div>
                            @enderror
                            </div>

                            <div class="mb-3">
                                <label>Phone Number</label>
                                <input type="text" name="phone" value="{{old('phone')}}" class="form-control" >
                                 @error('phone')
                                    <div class="text-danger">{{$message}}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" value="{{old('password')}}" class="form-control" >
                                 @error('password')
                                    <div class="text-danger">{{$message}}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label>Address</label>
                            <textarea name="address" class="form-control " placeholder="Address"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Register
                            </button>

                            <div class="text-center mt-3">
                                Already Have Account ?
                                <a href="{{url('user/login')}}">Login</a>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection