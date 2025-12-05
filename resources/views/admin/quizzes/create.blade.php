@extends('layouts.app')

@section('content')
<h2>Create Quiz</h2>

<form action="{{ route('admin.quizzes.store') }}" method="POST">
    @csrf

    <label>Title</label>
    <input type="text" name="title" required class="form-control">

    <label>Duration (minutes)</label>
    <input type="number" name="duration" required class="form-control">

    <label>No of Questions</label>
    <input type="number" name="no_of_questions" required class="form-control">

    <label>Total Score</label>
    <input type="number" name="total_score" required class="form-control">

    <button class="btn btn-primary mt-3">Create Quiz</button>
</form>
@endsection
