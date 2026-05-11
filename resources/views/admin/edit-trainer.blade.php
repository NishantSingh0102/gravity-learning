@extends('admin.includes.main')

@push('title')
    <title>Edit Trainer</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card shadow-sm border-0 p-4">
            <h4 class="mb-3">Edit Trainer</h4>

            <form action="{{url('admin/edit-trainer/'.$trainer->t_id)}}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trainer Name</label>
                        <input type="text" name="t_name" value="{{$trainer -> t_name}}" class="form-control" placeholder="Enter Trainer Name">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trainer Number</label>
                        <input type="tel" name="t_number" value="{{$trainer -> t_number}}" class="form-control" placeholder="Enter Trainer Number">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trainer Email</label>
                        <input type="mail" name="t_email" value="{{$trainer -> t_email}}" class="form-control" placeholder="Enter Trainer Email">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Test Description</label>
                        <textarea class="form-control" name="t_description" rows="4">{{$trainer -> t_description}}</textarea>
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary btn-sm">Update Trainer</button>
                    </div>

                </div>
            </form>

        </div>

    </div>
</main>

@endsection