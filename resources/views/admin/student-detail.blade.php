@extends('admin.includes.main')

@section('content')

<main class="p-4">
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0">Student Full Details</h3>
            <a href="{{ url('admin/student') }}" class="btn btn-secondary btn-sm">
                Back
            </a>
        </div>

        <div class="row">
            

            <!-- Personal Information -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-primary text-white fw-semibold">
                        Personal Information
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-bordered mb-0">
                            <tr>
                                <th width="40%">Full Name</th>
                                <td>{{$student->student_name}}</td>
                            </tr>
                            <tr>
                                <th>Father Name</th>
                                <td>ABC Singh</td>
                            </tr>
                            <tr>
                                <th>Date of Birth</th>
                                <td>01-02-2000</td>
                            </tr>
                            <tr>
                                <th>Gender</th>
                                <td>Male</td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{$student->user->address}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-success text-white fw-semibold">
                        Contact Information
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-bordered mb-0">
                            <tr>
                                <th width="40%">Email</th>
                                <td>{{$student->user->email}}</td>
                            </tr>
                            <tr>
                                <th>Phone Number</th>
                                <td>{{$student->user->phone}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Course Details -->
            <div class="col-md-12 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white fw-semibold">
                        Course Details
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-bordered text-center mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Enrollment No</th>
                                    <th>Trainer ID</th>
                                    <th>Trainer Name</th>
                                    <th>Course Name</th>
                                    <th>Join Date</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{$student->user->s_id}}</td>
                                    <td>{{001}}</td>
                                    <td>{{$student->course->c_t_name}}</td>
                                    <td>{{$student->course->c_name}}</td>
                                    <td>{{$student->created_at}}</td>
                                                                        
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Progress Details -->
            <div class="col-md-12 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-warning fw-semibold">
                        Progress Details
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-bordered text-center mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Completed Lectures</th>
                                    <th>Pending Lectures</th>
                                    <th>Assignment Status</th>
                                    <th>Test Marks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>50%</td>
                                    <td>50%</td>
                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                    </td>
                                    <td>100</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Payment Information -->
            <div class="col-md-12 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-info text-white fw-semibold">
                        Payment Information
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-bordered text-center align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Transaction ID</th>
                                    <th>Payment Mode</th>
                                    <th>Amount Paid</th>
                                    <th>Payment Date</th>
                                    <th>Payment Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{$student->student_payment_id}}</td>
                                    <td>Online</td>
                                    <td>{{$student->course->c_price}}</td>
                                    <td>{{$student->created_at}}</td>
                                    <td>
                                        <span class="badge bg-success">
                                            Paid
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

    </div>
</main>

@endsection