<?php

namespace App\Repository;

use App\Models\Fee;
use App\Models\Fee_Invoice;
use App\Models\Grade;
use App\Models\Student;
use App\Models\StudentAccount;
use Illuminate\Support\Facades\DB;

class FeeInvoiceRepository implements FeeInvoiceRepositoryInterface
{
    public function index()
    {
        $Fee_invoices = Fee_Invoice::all();
        $Grades = Grade::all();
        return view('pages.fee_Invoices.index', compact('Fee_invoices', 'Grades'));
    }

    public function store($request)
    {
        $List_Fees = $request->List_Fees;
        DB::beginTransaction();

        try{
            foreach ($List_Fees as $List_Fee) {
                $fee_Invoice = new Fee_Invoice();
                $fee_Invoice->invoice_date = date('Y-m-d');
                $fee_Invoice->student_id = $List_Fee['student_id'];
                $fee_Invoice->Grade_id = $request->Grade_id;
                $fee_Invoice->Classroom_id = $request->Classroom_id;
                $fee_Invoice->fee_id = $List_Fee['fee_id'];
                $fee_Invoice->amount = $List_Fee['amount'];
                $fee_Invoice->description = $List_Fee['description'];
                $fee_Invoice->save();


                $stu = new StudentAccount();
                $stu->student_id = $List_Fee['student_id'];
                $stu->fee_invoice_id = $fee_Invoice->id;
                $stu->date = date('Y-m-d');
                $stu->type = 'invoice';
                $stu->Debit = $List_Fee['amount'];
                $stu->credit = 0.00;
                $stu->description = $List_Fee['description'];
                $stu->save();
            }

            DB::commit();

            toastr()->success(trans('message.success'));
            return redirect()->route('Fees_Invoices.index');
        }

        catch (\Exception $e) {
        DB::rollback();
        return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }

    public function show($id)
    {
        $student = Student::findorfail($id);
        $fees = Fee::where('classroom_id', $student->Classroom_id)->get();
        return view('pages.Fee_invoices.add', compact('student', 'fees'));
    }


    public function edit($id)
    {
        $fee_invoices = Fee_invoice::findorfail($id);
        $fees = Fee::where('Classroom_id',$fee_invoices->Classroom_id)->get();
        return view('pages.Fee_invoices.edit', compact('fee_invoices', 'fees'));
    }

    public function update($request)
    {
        DB::beginTransaction();

        try{

                $fee_Invoice =Fee_Invoice::findorFail($request->id);
                $fee_Invoice->fee_id =$request->fee_id;
                $fee_Invoice->amount = $request->amount;
                $fee_Invoice->description =$request->description;
                $fee_Invoice->save();


                $stu = StudentAccount::where('fee_invoice_id',$request->id)->first();
                $stu->Debit = $request->amount;
                $stu->description = $request->description;
                $stu->save();


            DB::commit();

            toastr()->success(trans('message.success'));
            return redirect()->route('Fees_Invoices.index');
        }

        catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request)
    {
        DB::beginTransaction();
        try {
            Fee_Invoice::findorFail($request->id)->delete();
            DB::commit();

            toastr()->success(trans('message.success'));
            return redirect()->route('Fees_Invoices.index');

        }

        catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }



    }
}
