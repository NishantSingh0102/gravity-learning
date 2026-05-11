@extends('admin.includes.main')

@push('title')
    <title>Edit Assignment</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card shadow-sm border-0 p-4">
            <h4 class="mb-3">Edit Assignment</h4>

            <form action="{{url('admin/edit-assignment/'.$assignments->a_id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Assignment Title</label>
                        <input type="text" name="a_title" value="{{$assignments->a_title}}" class="form-control">
                    </div>

                    <div class="col-lg-12 mb-3">
                        <label class="form-label">Course</label>
                        <select class="form-select" name="c_id" aria-label="Default select example">
                        @foreach($courses as $course)
                            <option value="{{ $course->c_id }}"
                                @if ($course->c_id == $assignments->c_id)
                                    selected
                                @endif> 
                                {{$course->c_name}}
                            </option>
                        @endforeach  
                        </select>

                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Marks</label>
                        <input type="number"  name="a_t_mark" value="{{$assignments->a_t_mark}}" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="a_d_date" value="{{$assignments->a_d_date}}" class="form-control">
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="a_description" rows="4">{{$assignments->a_description}}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <a href="{{ asset('storage/'.$assignments->a_file) }}" target="_blank" class="btn btn-info btn-sm">
                            Current File
                        </a>                    
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Replace File</label>
                        <input type="file" name="a_file" class="form-control">
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary btn-sm">Update Assignment</button>
                    </div>

                </div>
            </form>

        </div>

    </div>
</main>

@endsection