@extends('admin.includes.main')

@push('title')
<title>Student View course</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Student Course</h5>
                <a href="{{url('admin/add-student-course')}}" class="btn btn-primary btn-sm">+ Add Student Course</a>
            </div>

             @session('msg')
                    <div class="alert alert-success">{{session('msg')}}</div>
            @endsession


            <div class="card-body">
                <div class="table-responsive">
                    <table  id="datatablesSimple" class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Chapter Title</th>
                                <th>Course</th>
                                <th>Trainer Name</th>
                                <th>Description</th>
                                <th>File</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                         @if($studentcourse -> count() > 0)
                                @foreach($studentcourse as $scourse)
                        
                            <tr>
                                <td>{{$scourse->course_id}}</td>
                                <td>{{$scourse->chapter_title}}</td>
                                <td>{{$scourse->course->c_name ?? 'N/A'}}</td>
                                <td>{{$scourse->c_trainer_name}}</td>
                                <td>{{$scourse->c_description}}</td>
                                <td>
                                    <a href="{{ asset('storage/'.$scourse->c_file) }}" target="_blank" class="btn btn-info btn-sm">
                                        View File
                                    </a>
                                </td>
                                
                                <td>
                                    <a href="{{ url('admin/edit-student-course/'.$scourse->course_id) }}" class="btn btn-success btn-sm">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                
                                    <form action="{{url('admin/delete-student-course/'.$scourse->course_id)}}" class="d-inline" method="post">
                                        @csrf
                                        @method('delete')
                                        <button class="btn btn-danger btn-sm">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                    
                                </td>
                            </tr>   
                        
                         @endforeach
                        @else
                                <tr>
                                    <td colspan="9" class="text-center text-primary fw-bold">
                                        No More Data Found
                                    </td>
                                </tr>
                            @endif
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection