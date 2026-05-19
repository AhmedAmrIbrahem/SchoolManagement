<?php

namespace App\Repository;

use App\Interface\QuestionInterface;
use App\Models\Question;
use App\Models\Quizze;

class QuestionRepository implements QuestionInterface
{

    public function index()
    {
        $questions  = Question::all();
        return view('pages.Questions.index',compact('questions'));
    }

    public function create()
    {
        $quizzes = Quizze::all();
        return view('pages.Questions.create',compact('quizzes'));
    }

    public function store($request)
    {
        try {
            Question::create([
                'title' => $request->title,
                'quizze_id' => $request->quizze_id,
                'right_answer' => $request->right_answer,
                'score' => $request->score,
                'answers'=> $request->answers,
            ]);

            toastr()->success(trans('message.success'));
            return redirect()->route('questions.index');
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $question = Question::findorFail($id);
        $quizzes = Quizze::all();

        return view('pages.Questions.edit',compact('question','quizzes'));
    }

    public function update($request)
    {
        try {
            Question::findorFail($request->id)->update([
                'title' => $request->title,
                'quizze_id' => $request->quizze_id,
                'right_answer' => $request->right_answer,
                'score' => $request->score,
                'answers'=> $request->answers,
            ]);

            toastr()->success(trans('message.update'));
            return redirect()->route('questions.index');
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request)
    {
        Question::findorFail($request->id)->delete();
        toastr()->success(trans('message.delete'));
        return redirect()->route('questions.index');
    }
}
