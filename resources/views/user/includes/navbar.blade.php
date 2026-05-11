@php use Illuminate\Support\Facades\Auth; @endphp

<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">EduZone</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>

                @if(Auth::check())
                <li class="nav-item"><a class="nav-link" href="{{ url('user/course') }}">Courses</a></li>
                @endif

                <li class="nav-item"><a class="nav-link" href="{{ url('user/about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('user/contact') }}">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/user/chat') }}">AI Chat</a></li>
                
            </ul>
            

            
            <!-- Right buttons -->
            @if(Auth::check())
                <a href="{{ url('/student') }}" target="_blank" class="btn btn-outline-primary me-2">Student</a>
                <form action="{{ route('user.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            @else
                 <a href="{{ url('/student-login') }}" target="_blank" class="btn btn-outline-primary me-2"> Student</a>
                <a href="{{ url('user/login') }}" class="btn btn-outline-primary me-2">Login</a>
                <a href="{{ url('user/register') }}" class="btn btn-primary">Register</a>
            @endif
        </div>
    </div>
</nav>
