@extends('student.includes.main')
@push('title')
<title>My Test</title>
@endpush
@section('content')

<main class="p-4">
    <div class="container-fluid">
        <h3 class="mb-4">
            Test
        </h3>
        <div class="row">

            <!-- Sidebar -->
            <div class="col-md-3 mb-4">
                <div class="list-group" id="testList" role="tablist">

                    @foreach($tests as $index => $test)

                        <a class="list-group-item list-group-item-action @if($index==0) active @endif" data-bs-toggle="list" href="#test{{ $test->t_id }}"role="tab">
                            {{ $test->t_title }}
                        </a>

                    @endforeach

                </div>
            </div>


            <!-- Test Content -->
            <div class="col-md-9">
                <div class="tab-content" id="testContent">

                    @foreach($tests as $index => $test)

                        <div class="tab-pane fade @if($index==0) show active @endif" id="test{{ $test->t_id }}" role="tabpanel">

                            <h3 class="mb-4">
                                {{ $test->course->c_name }} Tests
                            </h3>

                            <h5>{{ $test->t_title }}</h5>
                            <p>Duration: <strong>{{ $test->t_time }}</strong></p>
                            <p>Last Date: <strong>{{ $test->t_date }}</strong></p>
                            <p>Total Marks: <strong>{{ $test->t_t_mark }}</strong></p>
                            <p>Test Link: <strong><a href="{{ $test->t_link }}" target="_blank" style="color:black;">{{ $test->t_link }}</a></strong></p>
                            <p>Description: {{ $test->t_description }}</p>
                            <div class="mt-3"><a href="{{ $test->t_link }}" target="_blank" class="btn btn-primary">Start Test</a></div>
                        </div>

                    @endforeach

                </div>
            </div>

        </div>
    </div>
</main>

@endsection