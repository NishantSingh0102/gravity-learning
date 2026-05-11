@extends('admin.includes.main')

@push('title')
    <title>Add Trainer</title>
@endpush

@section('content')

<main>
    <div class="container-fluid px-4 mt-4">
        <div class="card p-4 shadow-sm">
            <h4 class="mb-3">Add New Trainer</h4>

            <form action="{{ url('admin/add-hometrainer') }}" method="POST" enctype="multipart/form-data">
                @csrf              
                <div class="row mt-3">
                    @if(session('msg'))
                        <div class="alert alert-success">
                            {{ session('msg') }}
                        </div>
                    @endif

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trainer Name</label>
                        <input type="text" value="{{old('t_name')}}" class="form-control" name="t_name">
                        @error('t_name')
                            <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                   

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trainer</label>
                        <select class="form-select" name="t_name" required>
                            <option selected disabled>Select The Trainer</option>
                            @foreach($trainer as $t)
                                <option value="{{ $t->t_name }}" {{ old('t_name') == $t->t_name ? 'selected' : '' }}>
                                    {{ $t->t_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="col-md-6 mb-3">
                        <label class="form-label">Duration</label>
                        <input type="text" value="{{old('c_duration')}}" class="form-control" name="c_duration">
                        @error('c_duration')
                                <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" value="{{old('t_description')}}" name="t_description" rows="4"></textarea>
                        @error('t_description')
                                <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Trainer Image</label>
                        <input type="file" value="{{old('t_image')}}" class="form-control" name="t_image">
                        @error('t_image')
                                <div class="text-danger">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            Add Trainer
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>
</main>

@endsection