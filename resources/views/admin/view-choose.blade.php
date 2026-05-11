@extends('admin.includes.main')

@push('title')
<title>All Choose</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All </h5>
                <a href="{{url('admin/add-choose')}}" class="btn btn-primary btn-sm">+ Add Choose</a>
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
                                <th>Title</th>
                                <th>Image</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($chooses -> count() > 0)
                                    @foreach($chooses as $choose)
                                    
                                        <tr>
                                            <td>{{$choose->c_id}}</td>
                                            <td>{{$choose->c_title}}</td>
                                            <td>
                                                <img src="{{asset('storage/'.$choose->c_image)}}" class="course-img">
                                            </td>
                                            <td>{{$choose->c_description}}</td>
                                            <td >

                                                <a href="{{ url('admin/edit-choose/'.$choose->c_id) }}" class="btn btn-success btn-sm">
                                                <i class="fa-solid fa-pen"></i>
                                                </a>

                                                <form action="{{url('admin/delete-choose',$choose->c_id)}}" class="d-inline" method="post">
                                                    @csrf
                                                    @method('delete')
                                                    <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="5" class="text-center text-primary fw-bold">
                                            No Data Found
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