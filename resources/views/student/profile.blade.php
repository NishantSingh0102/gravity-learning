@extends('student.includes.main')
@push('title')
<title>Profile</title>
@endpush()
@section('content')

    <main>  
        <form action="{{url('student/profile')}}">
            <div class="container p-4">
                @session('msg')
                    <class class="alert alert-success">{{ session('msg') }}</class>
                @endsession
                <div class="card p-4">
                    <div class="row">
                        <div class="col-xl-8 col-md-8">
                            <h4>Basic Information</h4>
                            <!-- Form -->
                            <div class="row mt-3">


                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Student Name</label>
                                    <input type="text" name="full_name" class="form-control" value="{{ $student->student_name }}" placehodler="Enter Your Name">
                                    @error('full_name')
                                        <class class="text-danger">{{ $message }}</class>
                                    @enderror
                                </div>

                                 <div class="col-lg-6 mb-3">
                                    <label class="form-label">Father Name</label>
                                    <input type="text" name="full_name" class="form-control"  value="{{ $student->father_name }}" placehodler="Enter Your Father Name">
                                    <!-- @error('full_name')
                                        <class class="text-danger">{{ $message }}</class>
                                    @enderror -->
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control"  value="{{ $student->student_email }}" placehodler="Enter Your Email">
                                    <!-- @error('email')
                                        <class class="text-danger">{{ $message }}</class>
                                    @enderror -->
                                </div>
                                                        
                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" name="phone" class="form-control"  value="{{ $student->student_phone }}" placehodler="+91">
                                    <!-- @error('phone')
                                        <class class="text-danger">{{ $message }}</class>
                                    @enderror -->
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="text"  name="dob" class="form-control"  value="{{ $student->student_DOB }}" placehodler="Enter Your Date Of Birth">
                                    <!-- @error('phone')
                                        <class class="text-danger">{{ $message }}</class>
                                    @enderror -->
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Gender</label>
                                    <input type="text"  class="form-control"  value="{{ $student->student_gender }}" placehodler="Enter Your Gender">
                                    <!-- @error('phone')
                                        <class class="text-danger">{{ $message }}</class>
                                    @enderror -->
                                </div>

                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea class="form-control" name="address">{{ $student->user->address ?? '' }}</textarea>
                                </div>



                            </div>
                        </div>
                        <!-- user img -->
                        <div class="col-xl-4 col-md-4 mt-5">
                            <div class="text-center">                     
                                <img src="{{asset('assets/profile/profile.png')}}" style="width:155px;">                             
                                <div class="mt-3">
                                    <label for="image" class="form-label btn btn-dark">Choose Image</label>
                                    <input type="file" name="image" class="form-control d-none" id="image">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- new -->
                <div class="card p-4 mt-4">
                    <div class="row">
                    <div class="col-xl-12 col-md-12">
                    <h4> Academic Information </h4>
                        <div class="row mt-3">

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Enrollment Number.</label></div>
                                <input type="text" name="en_number" class="form-control"  value="{{ $student->s_id }}" disabled>
                                <!-- @error('gst_number')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Trainer Id</label></div>
                                <input type="text" name="en_number" class="form-control"  value="{{ $student->s_id }}" disabled>
                                <!-- @error('gst_number')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Trainer Name</label></div>
                                <input type="text" name="en_number" class="form-control"  value="{{ $student->course->c_t_name }}" disabled>
                                <!-- @error('gst_number')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>
                            

                            <div class="col-lg-6 mb-3">
                                <label>Courses</label>
                                <input type="text" class="form-control" value="{{ $courseNames }}" disabled>
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Course Duration</label></div>
                                <input type="text" name="join_date" class="form-control"  value="{{ $student->course->c_duration}}" disabled>
                                <!-- @error('business_category')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                        </div>
                    </div>
                    </div>
                </div>

                <!-- payment Information -->
                    <div class="card p-4 mt-4">
                    <div class="row">
                    <div class="col-xl-12 col-md-12">
                    <h4>Progress Card</h4>
                                  
                        <div class="row mt-3">

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Completed Lectures</label>
                                </div>
                                <input type="text" name="completed_lectures" class="form-control"  value="50%" disabled>
                                <!-- @error('bank_account_no')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Pending Lectures</label>
                                </div>
                                <input type="text" name="pending_lectures" class="form-control"  value="50%" disabled>
                                <!-- @error('bank_account_no')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Assignment Status</label>
                                </div>
                                <input type="text" name="assignment_status" class="form-control"  value="Pending" disabled>
                                <!-- @error('bank_account_no')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Test marks</label>
                                </div>
                                <input type="text" name="test" value="100" class="form-control" disabled>
                                <!-- @error('bank_account_no')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>
                            
                            <div class="mb-3">
                            <a href="{{url('student/update_profile')}}" class="btn btn-primary" role="button">Update Profile</a>
                            <a href="#" class="btn btn-primary" role="button">Back</a>
                            </div>
                            
                        </div>  

                    </div>
                    </div>
                </div>



            </div>  
        </form>          
    </main>
            
@endsection