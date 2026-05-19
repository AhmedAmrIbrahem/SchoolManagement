<?php

namespace App\Repository;

interface FeeRepositoryInterface
{
    public function create();
    public function store($request);

    public function edit($id);
    public function update($request);

    public function show($id);

    public function destroy($request);


}
