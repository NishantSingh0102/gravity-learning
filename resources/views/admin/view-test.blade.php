@extends('admin.includes.main')

@push('title')
<title>All Test</title>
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
                                <th>Title</th>
                                <th>Course</th>
                                <th>Marks</th>
                                <th>Last Date</th>
                                <th>Time Limit</th>
                                <th>Test Link</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($tests->count() > 0)
                            @foreach($tests as $test)
                            <tr>
                                {{-- <td>{{$test -> t_id}}</td> --}}
                                <td>{{ $loop -> iteration  }}</td>
                                <td>{{$test -> t_title}}</td>
                                <td>{{$test ->course?->c_name ?? 'N/A' }}</td>
                                <td>{{$test -> t_t_mark}}</td>
                                <td>{{$test -> t_date}}</td>
                                <td>{{$test -> t_time}}</td>
                                <td>
                                    <a href="{{ $test->t_link }}" target="_blank" class="btn btn-info btn-sm">
                                        View File
                                    </a>
                                </td>
                                <td>{{$test -> t_description}}</td>
                                <td>
                                    <a href="{{url('admin/edit-test/'.$test->t_id)}}" class="btn btn-success btn-sm"><i class="fa-solid fa-pen"></i></a>
                                    <form class="d-inline" action="{{url('admin/delete-test/'.$test->t_id)}}" method="post">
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