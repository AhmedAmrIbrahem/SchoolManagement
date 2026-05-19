<?php

namespace App\Repository;

use App\Models\FundAccount;
use App\Models\ReceiptStudent;
use App\Models\Student;
use App\Models\StudentAccount;
use App\Repository\ReceiptStudentsRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ReceiptStudentsRepository implements ReceiptStudentsRepositoryInterface
{
    public function index()
    {
        $receipt_students = ReceiptStudent::all();
        return view('pages.Receipt.index', compact('receipt_students'));
    }

    public function show($id)
    {
        $student = Student::findorFail($id);
        return view('pages.Receipt.add', compact('student'));
    }

    public function store($request)
    {
        DB::beginTransaction();
        try {

            $res = new ReceiptStudent();
            $res->date = date('Y-m-d');
            $res->student_id = $request->student_id;
            $res->Debit = $request->Debit;
            $res->description = $request->description;
            $res->save();

            $fun = new FundAccount();
            $fun->date = date('Y-m-d');
            $fun->receipt_id = $res->id;
            $fun->Debit = $request->Debit;
            $fun->credit = 0.00;
            $fun->description = $request->description;
            $fun->save();

            $stu = new StudentAccount();
            $stu->date = date('Y-m-d');
            $stu->type = 'receipt';
            $stu->receipt_id = $res->id;
            $stu->student_id = $request->student_id;
            $stu->Debit=0.00;
            $stu->credit = $request->Debit;
            $stu->description = $request->description;
            $stu->save();

            DB::commit();
            toastr()->success(trans('message.success'));
            return redirect()->route('receipt_students.index');
        }

        catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $receipt_student = ReceiptStudent::findorfail($id);
        return view('pages.Receipt.edit',compact('receipt_student'));
    }

    public function update($request)
    {
        DB::beginTransaction();
        try {

            $res = ReceiptStudent::findorFail($request->id);
            $res->date = date('Y-m-d');
            $res->student_id = $request->student_id;
            $res->Debit = $request->Debit;
            $res->description = $request->description;
            $res->save();

            $fun =  FundAccount::where('receipt_id',$request->id)->first();
            $fun->date = date('Y-m-d');
            $fun->receipt_id = $res->id;
            $fun->Debit = $request->Debit;
            $fun->credit = 0.00;
            $fun->description = $request->description;
            $fun->save();

            $stu =  StudentAccount::where('receipt_id',$request->id)->first();
            $stu->date = date('Y-m-d');
            $stu->type = 'receipt';
            $stu->receipt_id = $res->id;
            $stu->student_id = $request->student_id;
            $stu->Debit=0.00;
            $stu->credit = $request->Debit;
            $stu->description = $request->description;
            $stu->save();

            DB::commit();
            toastr()->success(trans('message.success'));
            return redirect()->route('receipt_students.index');
        }

        catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request)
    {
        try {
            ReceiptStudent::destroy($request->id);
            toastr()->error(trans('message.delete'));
            return redirect()->back();
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
