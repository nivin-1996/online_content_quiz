@extends('layouts.app')

@section('content')
<h2>Quiz List</h2>

<a href="{{ route('admin.quizzes.create') }}" class="btn btn-success mb-3">Create Quiz</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Title</th>
            <th>Duration</th>
            <th>Questions</th>
            <th>Total Score</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($quizzes as $quiz)
        <tr>
            <td>{{ $quiz->title }}</td>
            <td>{{ $quiz->duration }} mins</td>
            <td>{{ $quiz->no_of_questions }}</td>
            <td>{{ $quiz->total_score }}</td>
            <td>
                <a href="{{ route('admin.quizzes.questions.create', $quiz->id) }}" 
                   class="btn btn-primary btn-sm">
                   Add Questions
                </a>

                <button class="btn btn-info btn-sm view-questions-btn"
                        data-quiz-id="{{ $quiz->id }}">
                    View
                </button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="modal fade" id="viewQuestionsModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Quiz Questions</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div id="questionsContent">Loading...</div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="editQuestionModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Question</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body" id="editQuestionContent">
        Loading...
      </div>
    </div>
  </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).on("click", ".view-questions-btn", function () {
    let quizId = $(this).data("quiz-id");

    $("#questionsContent").html("Loading...");

    $.ajax({
        url: "/admin/quizzes/" + quizId + "/questions",
        method: "GET",
        success: function (response) {
            $("#questionsContent").html(response);
            $("#viewQuestionsModal").modal("show");
        }
    });
});

$(document).on("click", ".edit-question-btn", function () {
    let questionId = $(this).data("question-id");

    $("#editQuestionContent").html("Loading...");

    $.ajax({
        url: "/admin/quizzes/questions/" + questionId + "/edit",
        success: function (response) {
            $("#editQuestionContent").html(response);
            $("#editQuestionModal").modal("show");
        }
    });
});

</script>

@endsection




