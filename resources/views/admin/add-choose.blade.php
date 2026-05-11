@extends('admin.includes.main')

@push('title')
    <title>Add Choose</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">

        <div class="card shadow-sm border-0 p-4">
            <h4 class="mb-3">Add New</h4>


            <form action="{{url('admin/add-choose')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    @if(session('msg'))
                        <div class="alert alert-success">
                            {{ session('msg') }}
                        </div>
                    @endif

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Choose Title</label>
                        <input type="text" class="form-control" value="{{old('c_title')}}" name="c_title" placeholder="Enter Choose title">
                         @error('c_title')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Choose Description</label>
                        <textarea class="form-control" name="c_description" rows="4"></textarea>
                         @error('c_description')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Choose Image</label>
                        <input type="file" value="{{old('c_image')}}" class="form-control" name="c_image">
                        @error('c_image')
                                <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            Add Choose
                        </button>
                    </div>


                </div>
            </form>

        </div>

    </div>
</main>

@endsection