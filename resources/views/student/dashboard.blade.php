@extends('student.includes.main')
@push('title')
<title>Student Dashboard</title>
@endpush
@section('content')

<main>
    
    <div class="container-fluid px-4 h-100">
        @session('msg')
        <div class="alert alert-primary">{{session('msg')}}</div>
        @endsession
        <h3 class="mt-4 mb-4">Welcome, {{session('studentName')}} 👋</h3>
            <div class="row align-items-stretch">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body text-center">
                            <h6>Enrolled Course</h6>
                            <h2>{{ $totalCourses }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body text-center">
                            <h6>Completed Lectures</h6>
                            <h2>5</h2>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body text-center">
                            <h6>Course Progress</h6>
                            <h2>75%</h2>
                            <div class="progress mt-2">
                                <div class="progress-bar" style="width:75%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body text-center">
                            <h6>Certificate Status</h6>
                            <span class="badge bg-warning">Pending</span>
                        </div>
                    </div>
                </div>

            </div>


            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header">
                    <h5>Chapters</h5>
                </div>
                <div class="card-body d-flex justify-content-between">
                    <div>
                        <h6>Continue Lecture:</h6>
                        <p>Auto Layout in Figma</p>
                        <p>Progress: 4 / 10 Videos</p>
                    </div>
                    <div class="align-self-center">
                        <a href="#" class="btn btn-primary">Resume ▶</a>
                    </div>
                </div>
            </div>



            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header">
                    <h5>My Tests</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Test</th>
                                <th>Status</th>
                                <th>Marks</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>UI Test 1</td>
                                <td><span class="badge bg-success">Completed</span></td>
                                <td>40 / 50</td>
                                <td>-</td>
                            </tr>

                            <tr>
                                <td>UI Test 2</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>-</td>
                                <td><a href="#" class="btn btn-sm btn-primary">Attempt</a></td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>


            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header">
                    <h5>Assignments</h5>
                </div>
                <div class="card-body">

                    <table class="table">
                        <thead>
                           <tr>
                              <th>Assignment</th>
                              <th>Status</th>
                              <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                               <td>Assignment 1</td>
                               <td><span class="badge bg-success">Submitted</span></td>
                                <td>-</td>
                            </tr>

                            <tr>
                                <td>Assignment 2</td>
                                <td><span class="badge bg-danger">Pending</span></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-dark">Upload</a>
                                </td>
                            </tr>

                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </main>

@endsection
