<?php

namespace App\Http\Controllers\Quizzes;

use App\Http\Controllers\Controller;
use App\Interface\QuizzeInterface;
use App\Models\Quizze;
use Illuminate\Http\Request;

class QuizzeController extends Controller
{

    protected $Quizze;
    public function __construct(QuizzeInterface $Quizze)
    {
        $this->Quizze = $Quizze;
    }
    public function index()
    {
        return $this->Quizze->index();
    }

    public function create()
    {
        return $this->Quizze->create();
    }


    public function store(Request $request)
    {
        return $this->Quizze->store($request);
    }


    public function show(Quizze $quizze)
    {
        //
    }

    public function edit($id)
    {
        return $this->Quizze->edit($id);
    }


    public function update(Request $request)
    {
        return $this->Quizze->update($request);
    }


    public function destroy(Request $request)
    {
        return $this->Quizze->destroy($request);
    }
}
