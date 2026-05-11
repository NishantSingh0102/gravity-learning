@extends('admin.includes.main')

@push('title')
    <title>Add Test</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card shadow-sm border-0 p-4">
            <h4 class="mb-3">Add New Test</h4>

            <form action="{{url('admin/add-test')}}" method="POST">
                @csrf
                <div class="row">
                    @if(session('msg'))
                        <div class="alert alert-success">
                            {{session('msg')}}
                        </div>
                    @endif
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Test Title</label>
                        <input type="text" name="t_title" class="form-control" placeholder="Enter Test title">
                        @error("t_title")
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Course</label>
                        <select class="form-select" name="c_id">
                        <option selected>Select The Course</option>
                            @if ($courses -> count() > 0)
                             @foreach($courses as $course)
                                <option value="{{ $course -> c_id }}">{{$course -> c_name}}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Marks</label>
                        <input type="text" name="t_t_mark" class="form-control">
                        @error("t_t_mark")
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="t_date" class="form-control">
                        @error("t_date")
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Time Limit</label>
                        <input type="time" name="t_time" class="form-control">
                        @error("t_time")
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Test Link</label>
                        <input type="test" name="t_link" class="form-control" placeholder="Enter Test Link">
                        @error("t_link")
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Test Description</label>
                        <textarea class="form-control" name="t_description" rows="4"></textarea>
                        @error("t_description")
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            Save Test
                        </button>
                    </div>

                </div>
            </form>

        </div>

    </div>
</main>

@endsection