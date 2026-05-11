@extends('admin.includes.main')

@push('title')
    <title>Add Trainer</title>
@endpush

@section('content')
    
<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card shadow-sm border-0 p-4">
            <h4 class="mb-3">Add New Trainer</h4>

            <form action="{{url('admin/add-trainer')}}" method="POST">
                @csrf
                <div class="row">
                    @if(session('msg'))
                        <div class="alert alert-success">
                            {{session('msg')}}
                        </div>
                    @endif
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trainer Name</label>
                        <input type="text" name="t_name" class="form-control" placeholder="Enter Trainer Name">
                        @error("t_name")
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trainer Number</label>
                        <input type="tel" name="t_number" class="form-control">
                        @error("t_number")
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Trainer Email</label>
                        <input type="mail" name="t_email" class="form-control">
                        @error("t_email")
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Trainer Description</label>
                        <textarea class="form-control" name="t_description" rows="4"></textarea>
                        @error("t_description")
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            Save Trainer
                        </button>
                    </div>

                </div>
            </form>

        </div>

    </div>
</main>

@endsection