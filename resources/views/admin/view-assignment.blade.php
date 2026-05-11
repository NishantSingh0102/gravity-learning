@extends('admin.includes.main')

@push('title')
<title>All Assignments</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Assignments</h5>
                <a href="{{url('admin/add-assignment')}}" class="btn btn-primary btn-sm">+ Add Assignment</a>
            </div>

             @session('msg')
                    <div class="alert alert-success">{{session('msg')}}</div>
            @endsession


            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatablesSimple" class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Assignment Title</th>
                                <th>Course</th>
                                <th>Total Marks</th>
                                <th>Due Date</th>
                                <th>Description</th>
                                <th>File</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                         @if($assignments -> count() > 0)
                                @foreach($assignments as $assignment)
                        
                            <tr>
                                <td>{{$assignment->a_id}}</td>
                                <td>{{$assignment->a_title}}</td>
                                <td>{{$assignment->course?->c_name ?? 'N/A'}}</td>
                                <td>{{$assignment->a_t_mark}}</td>
                                <td>{{$assignment->a_d_date}}</td>
                                <td>{{$assignment->a_description}}</td>
                                <td>
                                    <a href="{{ asset('storage/'.$assignment->a_file) }}" target="_blank" class="btn btn-info btn-sm">
                                        View File
                                    </a>
                                </td>
                                
                                <td>
                                    <a href="{{ url('admin/edit-assignment/'.$assignment->a_id) }}" class="btn btn-success btn-sm">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                
                                    <form action="{{url('admin/delete-assignment/'.$assignment->a_id)}}" class="d-inline" method="post">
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