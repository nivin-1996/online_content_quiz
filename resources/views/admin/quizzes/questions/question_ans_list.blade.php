@if($questions->isEmpty())
    <p>No questions added yet.</p>
@else
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Question</th>
            <th>Options</th>
            <th>Answer</th>
            <th>Edit</th>
        </tr>
    </thead>
    <tbody>
    @foreach($questions as $q)
        <tr>
            <td>{{ $q->question }}</td>
            <td>
                1) {{ $q->option_1 }} <br>
                2) {{ $q->option_2 }} <br>
                3) {{ $q->option_3 }} <br>
                4) {{ $q->option_4 }}
            </td>
            <td>{{ $q->answer }}</td>
            <td>
                <button 
                    class="btn btn-warning btn-sm edit-question-btn"
                    data-question-id="{{ $q->id }}">
                    Edit
                </button>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
