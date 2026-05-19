<?php

namespace App\Interface;

interface QuizzeInterface
{
    public function index();
    public function create();
    public function store($request);
    public function edit($id);
    public function update($request);
    public function destroy($request);
}
