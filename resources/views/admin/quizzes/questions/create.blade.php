@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Add Question to: {{ $quiz->title }}</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.quizzes.questions.store', $quiz->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Question</label>
                <textarea name="question" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label>Option 1</label>
                <input type="text" name="option1" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Option 2</label>
                <input type="text" name="option2" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Option 3</label>
                <input type="text" name="option3" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Option 4</label>
                <input type="text" name="option4" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Correct Answer</label>
                <select name="correct_answer" class="form-control" required>
                    <option value="option1">Option 1</option>
                    <option value="option2">Option 2</option>
                    <option value="option3">Option 3</option>
                    <option value="option4">Option 4</option>
                </select>
            </div>

            <button class="btn btn-success">Save Question</button>
        </form>
    </div>
</div>
@endsection
