@extends('admin.includes.main')

@push('title')
    <title>Edit Course</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card p-4 shadow-sm">
            <h4 class="mb-3">Edit Course</h4>

            <form action="{{ url('admin/edit-course/'.$course->c_id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mt-3">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Course Name</label>
                        <input type="text" name="c_name" class="form-control" value="{{ $course->c_name }}">
                        @error('c_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trainer</label>
                        <select name="c_t_name" class="form-select">
                            @foreach($trainer as $t)
                            <option value="{{ $t->t_name }}" {{ $course->c_t_name == $t->t_name ? 'selected' : '' }}>
                            {{ $t->t_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Duration</label>
                        <input type="text" name="c_duration"class="form-control" value="{{ $course->c_duration }}">
                        @error('c_duration')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price</label>
                        <input type="text" name="c_price"class="form-control" value="{{ $course->c_price }}">
                        @error('c_price')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="c_description" class="form-control" rows="4">{{ $course->c_description }}</textarea>
                        @error('c_description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Current Image</label><br>
                        <img src="{{ asset('storage/'.$course->c_image) }}" width="120" class="mb-2 rounded shadow-sm">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Change Image</label>
                        <input type="file" name="c_image"class="form-control">
                        @error('c_image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary btn-sm">Update Course</button>
                    </div>

                </div>
            </form>

        </div>

    </div>
</main>

@endsection