@extends('student.includes.main')
@push('title')
<title>Update Profile</title>
@endpush()
@section('content')
    <main>  
        <form action="{{url('student/update_profile')}}">
            <div class="container p-4">
                <!-- @session('msg')
                    <class class="alert alert-success">{{ session('msg') }}</class>
                @endsession -->
                <div class="card p-4">
                    <div class="row">
                        <div class="col-xl-8 col-md-8">
                            <h4>Basic Information</h4>
                            <!-- Form -->
                            <div class="row mt-3">


                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Student Name</label>
                                    <input type="text" name="full_name" class="form-control" value="John Doi" placehodler="Enter Your Name">
                                    <!-- @error('full_name')
                                        <class class="text-danger">{{ $message }}</class>
                                    @enderror -->
                                </div>

                                 <div class="col-lg-6 mb-3">
                                    <label class="form-label">Father Name</label>
                                    <input type="text" name="full_name" class="form-control" value="ABC" placehodler="Enter Your Father Name">
                                    <!-- @error('full_name')
                                        <class class="text-danger">{{ $message }}</class>
                                    @enderror -->
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="john123@gmail.com" placehodler="Enter Your Email">
                                    <!-- @error('email')
                                        <class class="text-danger">{{ $message }}</class>
                                    @enderror -->
                                </div>
                                                        
                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" name="phone" class="form-control" value="7896541230"  placehodler="+91">
                                    <!-- @error('phone')
                                        <class class="text-danger">{{ $message }}</class>
                                    @enderror -->
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="text"  name="dob" class="form-control" value="01-02-2000" placehodler="Enter Your Date Of Birth">
                                    <!-- @error('phone')
                                        <class class="text-danger">{{ $message }}</class>
                                    @enderror -->
                                </div>

                                <div class="col-lg-6 mb-3">
                                    <label class="form-label">Gender</label>
                                    <input type="text"  value="male"  class="form-control" name="gender" placehodler="Enter Your Gender">
                                    <!-- @error('phone')
                                        <class class="text-danger">{{ $message }}</class>
                                    @enderror -->
                                </div>

                                <div class="col-lg-12 mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea class="form-control" name="address" placehodler="Enter Your Address">Monica Geller 123 Main St, Apt 4B New York, NY 10001</textarea>
                                    <!-- @error('address')
                                        <class class="text-danger">{{ $message }}</class>
                                    @enderror -->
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
                                <input type="text" name="en_number" disabled class="form-control"  value="20250001">
                                <!-- @error('gst_number')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Trainer Id</label></div>
                                <input type="text" name="en_number" disabled class="form-control"  value="20250001">
                                <!-- @error('gst_number')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Trainer Name</label></div>
                                <input type="text" name="en_number" disabled class="form-control"  value="20250001">
                                <!-- @error('gst_number')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>
                            

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Course Name</label></div>
                                <input type="text" name="course_name" disabled class="form-control"  value="UI/UX ">
                                <!-- @error('business_category')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Join Date</label></div>
                                <input type="text" name="join_date" disabled class="form-control"  value="01-01-2025 ">
                                <!-- @error('business_category')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">End Date</label></div>
                                <input type="text" name="end_date" disabled class="form-control"  value="01-03-2025 ">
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
                                <input type="text" name="completed_lectures" disabled class="form-control"  value="50%">
                                <!-- @error('bank_account_no')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Pending Lectures</label>
                                </div>
                                <input type="text" name="pending_lectures"  disabled class="form-control"  value="50%">
                                <!-- @error('bank_account_no')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Assignment Status</label>
                                </div>
                                <input type="text" name="assignment_status" disabled class="form-control"  value="Pending">
                                <!-- @error('bank_account_no')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                            <div class="col-lg-6 mb-3">
                                <div class="mb-2">
                                <label for="form-lable">Test marks</label>
                                </div>
                                <input type="text" name="test" value="100" disabled class="form-control">
                                <!-- @error('bank_account_no')
                                    <class class="text-danger">{{ $message }}</class>
                                @enderror -->
                            </div>

                        <div class="mb-3">
                            <a href="{{url('student/profile')}}" class="btn btn-primary" role="button">Back</a>
                            </div>
                        </div>  
                    
                    </div>
                    </div>
                </div>



            </div>  
        </form>          
    </main>
            
@endsection()