@extends('layouts.app')

@section('content')
<div class="container">

    <h3>{{ $quiz->title }} ({{ $quiz->duration }} min)</h3>

    <div class="progress mb-3">
        <div id="timerBar" class="progress-bar bg-success" role="progressbar" style="width: 100%">
            {{ $quiz->duration }}:00
        </div>
    </div>

    <form id="quizForm" action="{{ route('quiz.submit', $attempt->id) }}" method="POST">
        @csrf
        @foreach($quiz->questions as $key => $q)
        <div class="card mb-3 p-3">
            <h5>Q{{ $key+1 }}: {{ $q->question }}</h5>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="answers[{{ $q->id }}]" value="a" required>
                <label class="form-check-label">{{ $q->option_a }}</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="answers[{{ $q->id }}]" value="b" required>
                <label class="form-check-label">{{ $q->option_b }}</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="answers[{{ $q->id }}]" value="c" required>
                <label class="form-check-label">{{ $q->option_c }}</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="answers[{{ $q->id }}]" value="d" required>
                <label class="form-check-label">{{ $q->option_d }}</label>
            </div>
        </div>
        @endforeach

        <button class="btn btn-success">Submit Quiz</button>
    </form>
</div>

<script>
let duration = {{ $quiz->duration * 60 }}; // seconds
const timerBar = document.getElementById('timerBar');

const interval = setInterval(() => {
    let minutes = Math.floor(duration / 60);
    let seconds = duration % 60;
    timerBar.style.width = (duration / ({{ $quiz->duration * 60 }}) * 100) + '%';
    timerBar.innerText = minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
    duration--;

    if (duration < 0) {
        clearInterval(interval);
        document.getElementById('quizForm').submit();
    }
}, 1000);
</script>

@endsection
