@extends('admin.includes.main')

@push('title')
    <title>Student Add Course</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">
        <div class="card p-4 shadow-sm">
            <h4 class="mb-3">Add New Student Course</h4>

            <form action="{{url('admin/add-student-course')}}" method="POST" enctype="multipart/form-data">
                @csrf              
                <div class="row mt-3">
                    @if(session('msg'))
                        <div class="alert alert-success">
                            {{ session('msg') }}
                        </div>
                    @endif

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Chapter Title</label>
                        <input type="text" value="{{old('chapter_title')}}" class="form-control" name="chapter_title">
                        @error('chapter_title')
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
{{-- 
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Trainer Name</label>
                        <input type="text" value="{{old('c_trainer_name')}}" class="form-control" name="c_trainer_name">

                        @error('c_trainer_name')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                     --}}
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Trainer</label>
                        <select class="form-select" name="c_trainer_name" required>
                            <option selected disabled>Select The Trainer</option>
                            @foreach($trainer as $t)
                                <option value="{{ $t->t_name }}" {{ old('c_trainer_name') == $t->t_name ? 'selected' : '' }}>
                                    {{ $t->t_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="c_description" rows="4">{{old('c_description')}}</textarea>
                        @error('c_description')
                                <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Course Video</label>
                        <input type="file" value="{{old('c_file')}}" class="form-control" name="c_file">
                        @error('c_file')
                                <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            Add Course
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>
</main>

@endsection