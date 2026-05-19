<?php

namespace App\Interface;

interface LibraryInterface
{
    public function index();
    public function create();
    public function store($request);
    public function edit($id);
    public function update($request);
    public function destroy($request);
    public function downloadAttachment($filename);

}
