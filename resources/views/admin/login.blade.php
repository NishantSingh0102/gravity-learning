@extends('student.layouts.main')
@push('title')
<title>Admin - Login</title>
@endpush()
@section('content')


<section>
    <div class="container position-absolute top-50 start-50 translate-middle">
        <div class="row">
            <div class="col-lg-10">
                <div class="row">
                
                    <div class="col-lg-6">
                        <div>
                            <img src="{{asset('assets/admin/login.jpg')}}" class="rounded-7 img-fluid">
                        </div>
                    </div>

                    <div class="col-lg-6 mt-5 p-5">
                        @session('msg')
                            <div class="alert alert-danger">{{session('msg')}}</div>
                        @endsession
                        <div> 
                            <form method="POST" action="{{ url('/admin/login') }}">
                            @csrf

                            <div class="col-lg-12 mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="admin">
                            </div>

                            <div class="col-lg-12 mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="******">
                            </div>

                            <button type="submit" class="btn btn-primary text-light form-control form-control-lg">
                            Login
                            </button>

                            </form>                      
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection()