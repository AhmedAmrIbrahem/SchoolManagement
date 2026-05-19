<?php

namespace App\Http\Controllers\Students;

use App\Http\Controllers\Controller;
use App\Repository\FeeInvoiceRepositoryInterface;
use Illuminate\Http\Request;

class FeeInvoiceController extends Controller
{

    protected $Fee_Invoice;
    public function __construct(FeeInvoiceRepositoryInterface $Fee_Invoice)
    {
        $this->Fee_Invoice = $Fee_Invoice;
    }
    public function index()
    {
        return $this->Fee_Invoice->index();
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        return $this->Fee_Invoice->store($request);
    }


    public function show($id)
    {
        return $this->Fee_Invoice->show($id);
    }


    public function edit($id)
    {
        return $this->Fee_Invoice->edit($id);
    }


    public function update(Request $request)
    {
        return $this->Fee_Invoice->update($request);
    }


    public function destroy(Request $request)
    {
        return $this->Fee_Invoice->destroy($request);
    }
}
