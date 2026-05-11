@extends('user.includes.main')
@push('title')
<title>Dashboard</title>
@endpush
@section('content')
{{-- 
<style>
/* Page background & text */
body.dark-mode {
    background-color: #121212 !important;
    color: #e0e0e0 !important;
}

/* Sections */
body.dark-mode section {
    background-color: #121212 !important;
    color: #e0e0e0 !important;
}

/* Cards */
body.dark-mode .card,
body.dark-mode .course-card,
body.dark-mode .feature-card,
body.dark-mode .shadow,
body.dark-mode .p-4,
body.dark-mode .bg-white {
    background-color: #1e1e1e !important;
    color: #e0e0e0 !important;
}

/* Buttons */
body.dark-mode .btn-primary {
    background-color: #0d6efd !important;
    border-color: #0d6efd !important;
    color: #fff !important;
}

/* Inputs, selects, textareas */
body.dark-mode input,
body.dark-mode textarea,
body.dark-mode select {
    background-color: #2c2c2c !important;
    color: #e0e0e0 !important;
    border: 1px solid #444 !important;
}

/* Links */
body.dark-mode a {
    color: #90caf9 !important;
}

/* Badges */
body.dark-mode .badge {
    background-color: #0d6efd !important;
    color: #fff !important;
}

/* Alerts */
body.dark-mode .alert {
    background-color: #333 !important;
    color: #fff !important;
}

/* Override text-muted */
body.dark-mode .text-muted {
    color: #b0b0b0 !important;
}

/* Images wrapper border shadows if any */
body.dark-mode .feature-img-wrapper img,
body.dark-mode .card img {
    filter: brightness(0.9);
}
</style> --}}

    @session('msg')
        <div class="alert alert-danger">{{session('msg')}}</div>
    @endsession
    <!-- <section style="background: linear-gradient(135deg,#f5f7ff,#eef1ff);">
        <div class="container py-5">
            <div class="row align-items-center">
                @foreach($users as $user)
                <div class="col-md-6">
                    <h3 class="mt-4 mb-4">
                        @if(Auth::check())
                            Welcome, {{ Auth::user()->name }} 👋
                        @else
                            Welcome 👋
                        @endif
                    </h3>
                    <h1 class="fw-bold display-5">Upgrade Your Skills With<span class="text-primary">Expert Courses</span></h1>
                    <p class="text-muted mt-3">
                        Learn UI/UX, Web Development, Digital Marketing & more with real-time projects.
                    </p>
                    <a href="{{url('user/course')}}" class="btn btn-primary px-4 mt-2 shadow">Explore Courses</a>
                </div>
                <div class="col-md-6 text-center ">
                    <img src="{{asset('assets/user/hero.png')}}" class="rounded-3" style=" width:90%;">
                </div>
                @endforeach
            </div>
        </div>
    </section> -->

    <section style="background: linear-gradient(135deg,#f5f7ff,#eef1ff);">
        <div class="container py-5">
            <div class="row align-items-center">

                <div class="col-md-6">
                    <h3 class="mt-4 mb-4">
                        @if(Auth::check())
                            Welcome, {{ Auth::user()->name }} 👋
                        @else
                            Welcome 👋
                        @endif
                    </h3>

                    <h1 class="fw-bold display-5">
                        Upgrade Your Skills With
                        <span class="text-primary">Expert Courses</span>
                    </h1>

                    <p class="text-muted mt-3">
                        Learn UI/UX, Web Development, Digital Marketing & more with real-time projects.
                    </p>

                    <a href="{{url('user/course')}}" class="btn btn-primary px-4 mt-2 shadow">
                        Explore Courses
                    </a>
                </div>

                <div class="col-md-6 text-center">
                    <img src="{{asset('assets/user/hero.png')}}" class="rounded-3" style="width:90%;">
                </div>

            </div>
        </div>
    </section>
    
    <section class="py-5" style="background:#f9fbff;">
        <div class="container">
            <h3 class="fw-bold text-center mb-5">Featured Courses</h3>
            <div class="row">
                @foreach($courses as $course)
                <div class="col-md-4 mb-4">
                    <div class="card course-card border-0 shadow-sm h-100">
                        <div class="position-relative">
                            <img src="{{asset('storage/'.$course->c_image)}}" class="card-img-top" style="height:220px; object-fit:cover;">
                            <span class="badge bg-primary position-absolute top-0 end-0 m-2"> ₹ {{$course->c_price}} </span>
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-1">{{$course->c_name}}</h5>
                            <p class="text-muted small mb-2">Trainer : {{$course->c_t_name}}</p>
                            <p class="text-muted small">Duration : {{$course->c_duration}}</p>
                            <div class="mb-2 text-warning">★ ★ ★ ☆ ☆</div>
                            <a href="{{ route('user.detail', $course->c_name) }}" class="btn btn-primary btn-sm w-100">View Course</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>


    <!-- MODERN WHY CHOOSE US -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h3 class="fw-bold mb-4">Why Choose Us</h3>
            <div class="row justify-content-center g-4">

                <!-- Feature Card 1 -->
                @foreach($chooses as $choose)
                <div class="col-md-4">
                    <div class="card p-4 shadow-sm h-100 feature-card text-center">
                        <div class="feature-img-wrapper">
                            <img src="{{asset('storage/'.$choose->c_image)}}" alt="Certified Trainers" class="feature-img rounded">
                        </div>
                        <h5 class="fw-bold mb-2">{{$choose->c_title}}</h5>
                        <p class="text-muted">{{$choose->c_description}}.</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>



    <!-- contact -->
   
    <section class="py-5" style="background:#f5f7ff;">
        <div class="container">

            <h2 class="text-center fw-bold mb-5">
                Get In <span class="text-primary">Touch</span>
            </h2>

            <div class="row align-items-center">

                <!-- LEFT SIDE -->
                <div class="col-md-6 mb-4">
                    <h4 class="fw-bold mb-3">We’d Love To Hear From You</h4>

                    <p class="text-muted">
                        Whether you have questions about our courses, enrollment 
                        process, or need support, our team is here to assist you.
                        Feel free to reach out using the contact form and we 
                        will get back to you as soon as possible.
                    </p>

                    <p class="text-muted">
                        Your learning journey matters to us and we are committed 
                        to providing the best possible support.
                    </p>
                </div>

                <!-- RIGHT FORM -->
                <div class="col-md-6">

                    {{-- Success Message --}}
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" 
                        method="POST" 
                        class="p-4 shadow bg-white rounded">

                        @csrf

                        <div class="mb-3">
                            <input type="text" 
                                name="name" 
                                class="form-control" 
                                placeholder="Your Name" 
                                required>
                        </div>

                        <div class="mb-3">
                            <input type="email" 
                                name="email" 
                                class="form-control" 
                                placeholder="Your Email" 
                                required>
                        </div>

                        <div class="mb-3">
                            <input type="text" 
                                name="phone" 
                                class="form-control" 
                                placeholder="Phone Number">
                        </div>

                        <div class="mb-3">
                            <select name="purpose" 
                                    class="form-control" 
                                    required>
                                <option value="" hidden>Reason for Contact</option>
                                <option value="Course Enquiry">Course Enquiry</option>
                                <option value="Enrollment Support">Enrollment Support</option>
                                <option value="Project Collaboration">Project Collaboration</option>
                                <option value="General Question">General Question</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <textarea name="message" 
                                    rows="4" 
                                    class="form-control" 
                                    placeholder="Your Message"
                                    required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Send Message
                        </button>

                    </form>
                </div>

            </div>

        </div>
    </section>
    
@endsection

