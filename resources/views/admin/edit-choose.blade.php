@extends('admin.includes.main')

@push('title')
    <title>Edit choose</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card p-4 shadow-sm">
            <h4 class="mb-3">Edit choose</h4>

            <form action="{{ url('admin/edit-choose/'.$choose->c_id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mt-3">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">choose Title</label>
                        <input type="text" name="c_title" class="form-control" value="{{ $choose->c_title }}">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="c_description" class="form-control" rows="3">{{ $choose->c_description }}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Current Image</label><br>
                        <img src="{{ asset('storage/'.$choose->c_image) }}" width="120" class="mb-2 rounded shadow-sm">                   </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Change Image</label>
                        <input type="file" name="c_image"class="form-control">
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