@extends('admin.includes.main')

@push('title')
    <title>All Courses</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Courses</h5>
                

                <a href="{{ url('admin/add-course') }}" class="btn btn-primary btn-sm">
                    + Add Course
                </a>
            </div>
            @session('msg')
                    <div class="alert alert-success">{{session('msg')}}</div>
            @endsession

            <div class="card-body">

                <div class="table-responsive">
                    <table id="datatablesSimple" class="table table-bordered table-hover text-center align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Course Name</th>
                                <th>Trainer Name</th>
                                <th>Duration</th>
                                <th>Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody> 

                            @if($courses->count() > 0)
                                @foreach($courses as $course)
                                    <tr>
                                        <td>{{ $course -> c_id }}</td>

                                        <td>
                                            <img src="{{asset('storage/'.$course->c_image)}}" class="course-img">
                                        </td>

                                        <td>{{ $course -> c_name }}</td>
                                        <td>{{ $course -> c_t_name }}</td>
                                        <td>{{ $course -> c_duration }}</td>
                                        <td class="text-success fw-bold">₹ {{ $course -> c_price }}</td>

                                        <td>
                                            <a href="{{ url('admin/edit-course/'. $course->c_id) }}" class="btn btn-success btn-sm">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <form action="{{url('admin/delete-course',$course->c_id)}}" class="d-inline" method="post">
                                                @csrf
                                                @method('delete')
                                                <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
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