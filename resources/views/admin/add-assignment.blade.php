@extends('admin.includes.main')

@push('title')
    <title>Add Assignment</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card shadow-sm border-0 p-4">
            <h4 class="mb-3">Add New Assignment</h4>
             @if(session('msg'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="font-size:14px; padding:5px 10px;">
                    {{ session('msg') }}
                </div>
            @endif   
            <form action="{{url('admin/add-assignment')}}" method="post" enctype="multipart/form-data">
            @csrf
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Assignment Title</label>
                        <input type="text" name="a_title" value="{{old('a_title')}}" class="form-control" placeholder="Enter assignment title">
                        @error('a_title')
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
                        <input type="number" name="a_t_mark" value="{{old('a_t_mark')}}"  class="form-control" placeholder="Enter marks">
                        @error('a_t_mark')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="a_d_date" value="{{old('a_d_date')}}" class="form-control">
                        @error('a_d_date')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Assignment Description</label>
                        <textarea class="form-control" name="a_description" rows="4">{{old('a_description')}}</textarea>
                        @error('a_description')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Upload Assignment File</label>
                        <input type="file"  name="a_file" value="{{old('a_file')}}" class="form-control">
                        @error('a_file')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>
                    

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            Save Assignment
                        </button>
                    </div>

                </div>
            </form>

        </div>

    </div>
</main>

@endsection