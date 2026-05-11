@extends('admin.includes.main')

@push('title')
<title>All Certificate</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Certificate</h5>
                <a href="{{url('admin/add-certificate')}}" class="btn btn-primary btn-sm">+ Add Certificate</a>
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
                                <th>Course</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($certificate->count() > 0)

                            @foreach($certificate as $certi)
                            <tr>
                                <td>{{$certi -> cert_id}}</td>
                                <td>{{$certi ->course->c_name}}</td>
                                <td>{{$certi -> created_at}}</td>
                               <td >                       
                                    <form class="d-inline" action="{{url('admin/delete-certificate/'.$certi->cert_id)}}" method="post">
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