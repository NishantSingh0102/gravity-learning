in admin side work stop from assignment



i want like if  status is student then go to my page else says unathorized user <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <a class="nav-link mt-4" href="{{url('student')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>

                            <a class="nav-link" href="{{url('student/course')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-book"></i></div>
                                My Course
                            </a>
                                                       
                            <a class="nav-link" href="{{url('student/assignment')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-file-lines"></i></div>
                                My Assignments
                            </a>

                            <a class="nav-link" href="{{url('student/test')}}">
                                <div class="sb-nav-link-icon"><i class="fa-regular fa-newspaper"></i></div>
                                My Tests
                            </a>

                            <a class="nav-link" href="{{url('student/certificate')}}">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-award"></i></div>
                                My Certificate
                            </a>


                            <a class="nav-link" href="{{url('student/profile')}}">
                                <div class="sb-nav-link-icon"><i class="fa-solid fa-address-card"></i></div>
                                Profile
                            </a>

                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        John Doe
                    </div>
                </nav>
            </div>
            @extends('student.layouts.main')
@push('title')
<title>student - Login</title>
@endpush()
@section('content')


<section>
    <div class="container position-absolute top-50 start-50 translate-middle">
        <div class="row">
            <div class="col-lg-10">
                <div class="row">
                    <!-- Register Img -->
                    <div class="col-lg-6">
                        <div>
                            <img src="{{asset('assets/student/student.png')}}" class="rounded-7 img-fluid">
                        </div>
                    </div>

                    <!-- Register Form -->
                    <div class="col-lg-6 mt-5 p-5">
                        <!-- @session('msg')
                            <div class="alert alert-danger">{{session('msg')}}</div>
                        @endsession -->
                        <div> 
                            <form method="POST" action="{{url('student-auth')}}">
                                @csrf
                                <div class="row">

                                <!-- Phone Number -->
                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input  type="tel" name="phone" class="form-control " placeholder="+91">
                                    <!-- @error('phone')
                                        <div class="text-danger">{{$message}}</div>
                                    @enderror -->
                                </div>

                                <!-- Password -->
                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control " placeholder="******">
                                    <!-- @error('password')
                                        <div class="text-danger">{{$message}}</div>
                                    @enderror -->
                                </div>
          
                                <button type="submit" class="btn btn-primary text-light form-control form-control-lg">Login</button>                           
                                <div class="text-center p-1"><a href="#" class="text-decoration-none text-dark">Forgotten Password?</a></div>
                            </form>                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection() when i click on this user page student btn