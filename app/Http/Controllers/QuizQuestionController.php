<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;

class QuizQuestionController extends Controller
{
    // Show question creation page
    public function create(Quiz $quiz)
    {
        return view('admin.quizzes.questions.create', compact('quiz'));
    }

    // Store Questions
    public function store(Request $request, Quiz $quiz)
    {
        $request->validate([
            'question' => 'required|string',
            'option1' => 'required|string',
            'option2' => 'required|string',
            'option3' => 'required|string',
            'option4' => 'required|string',
            'correct_answer' => 'required|string',
        ]);

        QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => $request->question,
            'option_1' => $request->option1,
            'option_2' => $request->option2,
            'option_3' => $request->option3,
            'option_4' => $request->option4,
            'answer' => $request->correct_answer,
        ]);

        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', 'Question added successfully!');
    }

    public function fetch($quizId)
    {
        $questions = QuizQuestion::where('quiz_id', $quizId)->get();

        return view('admin.quizzes.questions.question_ans_list', compact('questions'));
    }


    public function edit($id)
    {
        $question = QuizQuestion::findOrFail($id);

        return view('admin.quizzes.questions.edit', compact('question'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'question' => 'required',
            'option_1' => 'required',
            'option_2' => 'required',
            'option_3' => 'required',
            'option_4' => 'required',
            'answer' => 'required',
        ]);

        $question = QuizQuestion::findOrFail($id);

        $question->update($request->all());

        return response()->json(['success' => true]);
    }


}
