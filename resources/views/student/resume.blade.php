@extends('student.includes.main')

@section('content')

<main class="p-4">
<div class="container-fluid">

@if($studentcourse->count() > 0)

    <h3 class="mb-4">
        {{ $studentcourse->first()->course->c_name ?? 'Course' }} Chapters
    </h3>

    <div class="row">
        <!-- Sidebar / Chapters -->
        <div class="col-md-3 mb-4">
            <div class="list-group" id="chapterList" role="tablist">
                @foreach($studentcourse as $key => $chapter)
                    <a class="list-group-item list-group-item-action {{ $key==0 ? 'active' : '' }}" 
                       data-bs-toggle="list" 
                       href="#chapter{{ $chapter->id }}" 
                       role="tab">

                        <b>Chapter:</b> {{ $chapter->chapter_title }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Content / Video -->
        <div class="col-md-9">
            <div class="tab-content" id="chapterContent">
                @foreach($studentcourse as $key => $chapter)

                    <div class="tab-pane fade {{ $key==0 ? 'show active' : '' }}" 
                         id="chapter{{ $chapter->id }}" 
                         role="tabpanel">

                        <h5>{{ $chapter->chapter_title }}</h5>
                        <p><b>Trainer:</b> {{ $chapter->c_trainer_name }}</p>
                        <p><b>Description:</b> {{ $chapter->c_description }}</p>

                        <div class="mb-2">
                            <video width="100%" height="350" controls style="border-radius:8px;">
                                <source src="{{ asset('storage/'.$chapter->c_file) }}">
                                Your browser does not support the video tag.
                            </video>
                        </div>

                    </div>

                @endforeach
            </div>
        </div>
    </div>

@else

    <div class="alert alert-info text-center">
        No more Chapter's uploaded here
    </div>

@endif

</div>
</main>

@endsection