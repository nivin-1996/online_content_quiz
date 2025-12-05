<form id="editQuestionForm">

    @csrf

    <input type="hidden" id="question_id" value="{{ $question->id }}">

    <div class="mb-3">
        <label>Question</label>
        <input type="text" class="form-control" id="question" value="{{ $question->question }}">
    </div>

    <div class="mb-3">
        <label>Option 1</label>
        <input type="text" class="form-control" id="option_1" value="{{ $question->option_1 }}">
    </div>

    <div class="mb-3">
        <label>Option 2</label>
        <input type="text" class="form-control" id="option_2" value="{{ $question->option_2 }}">
    </div>

    <div class="mb-3">
        <label>Option 3</label>
        <input type="text" class="form-control" id="option_3" value="{{ $question->option_3 }}">
    </div>

    <div class="mb-3">
        <label>Option 4</label>
        <input type="text" class="form-control" id="option_4" value="{{ $question->option_4 }}">
    </div>

    <div class="mb-3">
        <label>Correct Answer</label>
        <select name="answer" id="answer" class="form-control" required>
            <option value="option_1" {{ $question->answer == 'option_1' ? 'selected' : '' }}>Option 1</option>
            <option value="option_2" {{ $question->answer == 'option_2' ? 'selected' : '' }}>Option 2</option>
            <option value="option_3" {{ $question->answer == 'option_3' ? 'selected' : '' }}>Option 3</option>
            <option value="option_4" {{ $question->answer == 'option_4' ? 'selected' : '' }}>Option 4</option>
        </select>
    </div>


    <button type="button" id="updateQuestionBtn" class="btn btn-success">
        Save Changes
    </button>

</form>

<script>
$("#updateQuestionBtn").click(function () {

    let id = $("#question_id").val();

    $.ajax({
        url: "/admin/quizzes/questions/" + id + "/update",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            question: $("#question").val(),
            option_1: $("#option_1").val(),
            option_2: $("#option_2").val(),
            option_3: $("#option_3").val(),
            option_4: $("#option_4").val(),
            answer: $("#answer").val(),
        },
        success: function() {
            alert("Question updated successfully");

            $("#editQuestionModal").modal("hide");

            // Refresh questions list inside main modal
            $(".view-questions-btn[data-quiz-id]").click();
        }
    });

});
</script>
