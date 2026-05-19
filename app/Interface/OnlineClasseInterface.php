<?php

namespace App\Interface;

interface OnlineClasseInterface
{
    public function index();
    public function create();

    public function indirectCreate();
    public function store($request);
    public function storeIndirect();

    public function destroy($request);
}
