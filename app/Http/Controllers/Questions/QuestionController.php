<?php

namespace App\Http\Controllers\Questions;

use App\Http\Controllers\Controller;
use App\Interface\QuestionInterface;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{

    protected $Question;

    public function __construct(QuestionInterface $Question){
        $this->Question = $Question;
    }
    public function index()
    {
        return $this->Question->index();
    }


    public function create()
    {
        return $this->Question->create();
    }


    public function store(Request $request)
    {
        return $this->Question->store($request);
    }


    public function show(Question $question)
    {
        //
    }


    public function edit($id)
    {
        return $this->Question->edit($id);
    }


    public function update(Request $request)
    {
        return $this->Question->update($request);
    }


    public function destroy(Request $request)
    {
        return $this->Question->destroy($request);
    }
}
