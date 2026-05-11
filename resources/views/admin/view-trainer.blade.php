@extends('admin.includes.main')

@push('title')
<title>All Trainer</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Test</h5>
                <a href="{{url('admin/add-test')}}" class="btn btn-primary btn-sm">+ Add Test</a>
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
                                <th>Trainer Name</th>
                                <th>Trainer Number</th>
                                <th>Trainer Email</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($trainers->count() > 0)
                            @foreach($trainers as $trainer)
                            <tr>
                                <td>{{$trainer->t_id}}</td>
                                <td>{{$trainer->t_name}}</td>
                                <td>{{$trainer->t_number}}</td>
                                <td>{{$trainer->t_email}}</td>
                                <td>{{$trainer->t_description}}</td>
                                <td>
                                    <a  href="{{url('admin/edit-trainer/'.$trainer->t_id)}}" class="btn btn-success btn-sm">
                                    <i class="fa-solid fa-pen"></i>
                                    </a>
                                
                                    <form class="d-inline" action="{{url('admin/delete-trainer/'.$trainer->t_id)}}" method="post">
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