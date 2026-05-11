@extends('admin.includes.main')

@push('title')
    <title>Admin Dashboard</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4">

        <h3 class="mt-4 mb-4">Admin Dashboard 👨‍💼</h3>

        <div class="row">

            <!-- Total Students -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Total Students</h6>
                        <h2>{{ $totalStudents }}</h2>
                    </div>
                </div>
            </div>

            <!-- Total Courses -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Total Courses</h6>
                        <h2>{{ $totalCourses }}</h2>
                    </div>
                </div>
            </div>

            <!-- Active Courses -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Active Users</h6>
                        <h2>{{ $totalUser }}</h2>
                    </div>
                </div>
            </div>

            <!-- Completed Courses -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Completed Courses</h6>
                        <h2>5</h2>
                    </div>
                </div>
            </div>

        </div>


        <div class="row">

            <!-- Total Assignments -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Total Assignments</h6>
                        <h2>{{ $totalAssignments }}</h2>
                    </div>
                </div>
            </div>

            <!-- Total Tests -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Total Tests</h6>
                        <h2>{{ $totalTest }}</h2>
                    </div>
                </div>
            </div>

            <!-- Certificates Issued -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Trainer</h6>
                        <h2>{{$totaltrainer}}</h2>
                    </div>
                </div>
            </div>

            <!-- Completion Rate -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100 text-center">
                    <div class="card-body">
                        <h6>Certificate Issued</h6>
                        <h2>{{ $totalcertificate }}</h2>
                    </div>
                </div>
            </div>

        </div>


        <div class="card shadow-sm border-0 mb-4">
            {{-- <div class="card-header">
                <h5 class="mb-0">Recent User Enrollments</h5>
            </div> --}}
            <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                <span>Recent User Enrollments</span>
                <a href="{{ url('admin/user') }}" class="btn btn-outline-primary btn-Light btn-sm">
                    <i class="fa-solid fa-left-long"></i> View All
                </a>
            </div>

            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>User Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recent as $rec)
                        <tr>
                            <td>{{$rec->name}}</td>
                            <td>{{$rec->phone}}</td>
                            <td>{{$rec->email}}</td>
                            <td>{{$rec->address}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>


        <!-- Recent Student Enrollments -->
        <div class="card shadow-sm border-0 mb-4">
            {{-- <div class="card-header">
                <h5 class="mb-0">Recent Student Enrollments</h5>
            </div> --}}
            <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                <span>Recent Student Enrollments</span>
                <a href="{{ url('admin/student') }}" class="btn btn-outline-primary btn-Light btn-sm">
                    <i class="fa-solid fa-left-long"></i> View All
                </a>
            </div>

            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Course</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($recentstudent as $student)
                        <tr>
                            <td>{{$student->student_name}}</td>
                            <td>{{$student->course->c_name}}</td>
                            <td>{{$student->created_at}}</td>
                            <td>
                                @if($student->status == 'verified')
                                <span class="badge bg-success">{{$student->status}}</span>
                                @else
                                <span class="badge bg-danger">{{$student->status}}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>


        <div class="card shadow-sm border-0 mb-4">

            {{-- <div class="card-header">
                <h5 class="mb-0">Latest Courses Added</h5>
            </div> --}}
            <div class="card-header d-flex justify-content-between align-items-center fw-bold">
                <span>Latest Courses Added</span>
                <a href="{{ url('admin/view-course') }}" class="btn btn-outline-primary btn-Light btn-sm">
                    <i class="fa-solid fa-left-long"></i> View All
                </a>
            </div>

            

            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Course</th>
                            <th>Trainer Name</th>
                            <th>Duration</th>
                            <th>Price</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($popular as $pop)
                        <tr>
                            <td style="width:120px;"><img src="{{ asset('storage/'.$pop->c_image) }}" alt="{{ $pop->c_name }}" style="width:80px; height:70px; object-fit:cover; border-radius:6px;"></td>
                            <td>{{$pop->c_name}}</td>
                            <td>{{$pop->c_t_name}}</td>
                            <td>{{$pop->c_duration}}</td>
                            <td>{{$pop->c_price}}</td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>

    </div>
</main>

@endsection