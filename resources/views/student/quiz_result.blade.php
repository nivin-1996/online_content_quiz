@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Quiz Result: {{ $quiz->title }}</h3>
    <h4>Score: {{ $attempt->score }}/{{ count($quiz->questions) }}</h4>

    @foreach($quiz->questions as $q)
    <div class="card mb-2 p-3">
        <b>{{ $q->question }}</b><br>
        <p>Your Answer: <span style="color: {{ $attempt->answers[$q->id] == $q->correct_option ? 'green' : 'red' }}">
            {{ strtoupper($attempt->answers[$q->id]) ?? 'Not Answered' }}
        </span></p>
        <p>Correct Answer: {{ strtoupper($q->correct_option) }}</p>
    </div>
    @endforeach
</div>
@endsection
