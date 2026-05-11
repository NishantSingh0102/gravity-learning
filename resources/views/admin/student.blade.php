@extends('admin.includes.main')

@push('title')
<title>Students List</title>
@endpush

@section('content')

<main>

    <div class="container-fluid px-4">
        <div class="card p-4 mt-3">
            <div class="d-flex">
                <h4>All Students</h4>
            </div>  

             @session('msg')
                    <div class="alert alert-success">{{session('msg')}}</div>
            @endsession
            
            <div class="mt-3">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student as $student)

                        <tr>
                            <td>{{$student->s_id}}</td>
                            <td>{{$student->student_name}}</td>
                            <td>{{$student->student_email}}</td>
                            <td>{{$student->course->c_name}}</td>
                            <td>
                                @if($student->status == 'verified')
                                <span class="badge bg-success">{{$student->status}}</span>
                                @else
                                <span class="badge bg-danger">{{$student->status}}</span>
                                @endif
                            </td>
                            <td>
                                <!-- student detail -->
                                <a href="{{url('admin/student-detail/'.$student->s_id)}}" class="btn btn-warning btn-sm"><i class="fa-solid fa-eye"></i></a>
                                <!-- verified -->
                                <a href="{{ route('student.verify',$student->s_id) }}" class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i></a>
                                <!-- not verify -->
                                <a href="{{ route('student.unverify',$student->s_id) }}" class="btn btn-danger btn-sm"><i class="fa-solid fa-xmark"></i></a>
                                {{-- delete --}}
                            
                                <form action="{{url('admin/delete-student',$student->s_id)}}" class="d-inline" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

@endsection