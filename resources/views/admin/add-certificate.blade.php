@extends('admin.includes.main')

@push('title')
    <title>Add Certificate</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card shadow-sm border-0 p-4">
            <h4 class="mb-4">Generate Certificate</h4>

            @session('msg')
                    <div class="alert alert-success">{{session('msg')}}</div>
            @endsession

            <form method="POST" action="{{ url('/admin/add-certificate') }}">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Select Course</label>
                        <select class="form-select" name="c_id" required>
                            <option value="" selected disabled>Select The Course</option>
                            @if ($courses->count() > 0)
                                @foreach($courses as $course)
                                    <option value="{{ $course->c_id }}">{{ $course->c_name }}</option>
                                @endforeach
                            @endif
                        </select>
                        @error('c_id')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 text-end mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Generate Certificate
                        </button>
                    </div>

                </div>
            </form>
        </div>

    </div>
</main>

@endsection