@extends('admin.includes.main')

@push('title')
    <title>Edit Student Course</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card shadow-sm border-0 p-4">
            <h4 class="mb-3">Edit Student Course</h4>

            <form action="{{url('admin/edit-student-course/'.$studentcourse->course_id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Chapter Title</label>
                        <input type="text" name="chapter_title" value="{{$studentcourse->chapter_title}}" class="form-control">
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Course</label>
                        <select class="form-select" name="c_id" aria-label="Default select example">

                        @foreach($courses as $course)
                            <option value="{{ $course->c_id }}"
                                @if ($course->c_id == $studentcourse->c_id)
                                    selected
                                @endif
                                > {{$course->c_name}}
                            </option>
                        @endforeach  
                        </select>

                    </div>

                    {{-- <div class="col-md-12 mb-3">
                        <label class="form-label">Trainer</label>
                        <select class="form-select" name="c_trainer_name" required>
                            <option selected disabled>Select The Trainer</option>
                            @foreach($trainer as $t)
                                <option value="{{ $t->t_name }}" {{ old('c_trainer_name') == $t->t_name ? 'selected' : '' }}>
                                    {{ $t->t_name }}
                                </option>
                            @endforeach
                        </select>
                    </div> --}}

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Trainer</label>
                        <select name="c_trainer_name" class="form-select">
                            @foreach($trainer as $t)
                            <option value="{{ $t->t_name }}" {{ $course->c_trainer_name == $t->t_name ? 'selected' : '' }}>
                            {{ $t->t_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="c_description" rows="4">{{$studentcourse->c_description}}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <a href="{{ asset('storage/'.$studentcourse->c_file) }}" target="_blank" class="btn btn-info btn-sm">
                            Current File
                        </a>                    
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Replace File</label>
                        <input type="file" name="c_file" class="form-control">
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