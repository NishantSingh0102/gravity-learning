@extends('admin.includes.main')

@push('title')
    <title>Edit Test</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card shadow-sm border-0 p-4">
            <h4 class="mb-3">Edit Test</h4>

            <form action="{{url('admin/edit-test/'.$tests->t_id)}}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Test Title</label>
                        <input type="text" name="t_title" value="{{$tests -> t_title}}" class="form-control" placeholder="Enter Test title">
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Course</label>
                        <select class="form-select" name="c_id" aria-label="Default select example">

                        @foreach($courses as $course)
                            <option value="{{ $course->c_id }}"
                                @if ($course->c_id == $tests->c_id)
                                    selected
                                @endif
                                > {{$course->c_name}}
                            </option>
                        @endforeach  
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Marks</label>
                        <input type="number" name="t_t_mark" value="{{$tests -> t_t_mark}}" class="form-control" placeholder="Enter marks">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="t_date" value="{{$tests -> t_date}}" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Test Link</label>
                        <input type="test" name="t_link" value="{{$tests -> t_link}}" class="form-control" placeholder="Enter Test Link">
                    </div>

                     <div class="col-md-6 mb-3">
                        <label class="form-label">Time Limit</label>
                        <input type="time" name="t_time" value="{{$tests -> t_time}}" class="form-control" placeholder="Enter Test Time">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Test Description</label>
                        <textarea class="form-control" name="t_description" rows="4">{{$tests -> t_description}}</textarea>
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary btn-sm">Update Test</button>
                    </div>

                </div>
            </form>

        </div>

    </div>
</main>

@endsection