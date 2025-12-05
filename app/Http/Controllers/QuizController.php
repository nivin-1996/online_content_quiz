<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::latest()->get();
        return view('admin.quizzes.index', compact('quizzes'));
    }

    // Show create quiz form
    public function create()
    {
        return view('admin.quizzes.create');
    }

    // Store quiz
    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required',
            'duration'     => 'required|integer',
            'no_of_questions' => 'required|integer',
            'total_score'  => 'required|integer',
        ]);

        $quiz = Quiz::create([
            'title'           => $request->title,
            'duration'        => $request->duration,
            'no_of_questions' => $request->no_of_questions,
            'total_score'     => $request->total_score,
            'quiz_date'     => now(),
        ]);

        return redirect()->route('admin.quizzes.index')
            ->with('success', 'Quiz created! Now add questions.');
    }

    public function destroy(Quiz $quiz) {
        $quiz->delete();
        return redirect()->route('quizzes.index')->with('success', 'Quiz deleted!');
    }
}
