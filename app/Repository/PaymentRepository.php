<?php

namespace App\Repository;

use App\Models\FundAccount;
use App\Models\PaymentStudent;
use App\Models\Student;
use App\Models\StudentAccount;
use App\Repository\PaymentRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PaymentRepository implements PaymentRepositoryInterface
{
    public function index()
    {
        $payment_students = PaymentStudent::all();
        return view('pages.Payment.index', compact('payment_students'));
    }
    public function show($id)
    {
        $student = Student::find($id);
        return view('pages.Payment.add', compact('student'));
    }
    public function store($request)
    {
        DB::beginTransaction();


        try{
            $pay = new PaymentStudent();
            $pay->date = date('Y-m-d');
            $pay->student_id = $request->student_id;
            $pay->amount = $request->Debit;
            $pay->description = $request->description;
            $pay->save();

            $fun  = new FundAccount();
            $fun->date = date('Y-m-d');
            $fun->payment_id = $pay->id;
            $fun->Debit = 0.00;
            $fun->credit = $request->Debit;
            $fun->description = $request->description;
            $fun->save();


            $stu = new StudentAccount();
            $stu->date = date('Y-m-d');
            $stu->type = 'Payment';
            $stu->payment_id = $pay->id;
            $stu->student_id = $request->student_id;
            $stu->Debit = $request->Debit;
            $stu->credit = 0.00;
            $stu->description = $request->description;
            $stu->save();


            DB::commit();

            toastr()->success(trans('message.success'));
            return redirect()->route('Payment_students.index');
        }

        catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }

    public function edit($id)
    {
        $payment_student = PaymentStudent::findorFail($id);
        return view('pages.Payment.edit', compact('payment_student'));
    }

    public function update($request)
    {

        DB::beginTransaction();

        try{
            $pay = PaymentStudent::findorFail($request->id);
            $pay->date = date('Y-m-d');
            $pay->student_id = $request->student_id;
            $pay->amount = $request->Debit;
            $pay->description = $request->description;
            $pay->save();

            $fun  = FundAccount::where('payment_id',$request->id)->first();
            $fun->date = date('Y-m-d');
            $fun->payment_id = $pay->id;
            $fun->Debit = 0.00;
            $fun->credit = $request->Debit;
            $fun->description = $request->description;
            $fun->save();


            $stu =  StudentAccount::where('payment_id',$request->id)->first();
            $stu->date = date('Y-m-d');
            $stu->type = 'Payment';
            $stu->payment_id = $pay->id;
            $stu->student_id = $request->student_id;
            $stu->Debit = $request->Debit;
            $stu->credit = 0.00;
            $stu->description = $request->description;
            $stu->save();


            DB::commit();

            toastr()->success(trans('message.update'));
            return redirect()->route('Payment_students.index');
        }

        catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request)
    {
        try {
            PaymentStudent::findorFail($request->id)->delete();
            toastr()->success(trans('message.delete'));
            return redirect()->route('Payment_students.index');
        }
        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
