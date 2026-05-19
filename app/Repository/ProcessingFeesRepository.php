<?php

namespace App\Repository;

use App\Models\ProcessingFee;
use App\Models\Student;
use App\Models\StudentAccount;
use App\Repository\ProcessingFeesRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ProcessingFeesRepository implements ProcessingFeesRepositoryInterface
{
    public function index()
    {
        $ProcessingFees = ProcessingFee::all();
        return view('pages.ProcessingFee.index', compact('ProcessingFees'));
    }
    public function show($id)
    {
        $student  = Student::find($id);
        return view('pages.ProcessingFee.add', compact('student'));
    }
    public function store($request)
    {
        DB::beginTransaction();

        try {
            $pro = new ProcessingFee();
            $pro->date = date('Y-m-d');
            $pro->student_id = $request->student_id;
            $pro->amount = $request->Debit;
            $pro->description = $request->description;
            $pro->save();

            $stu = new StudentAccount();
            $stu->date = date('Y-m-d');
            $stu->type = 'ProcessingFee';
            $stu->processing_id = $pro->id;
            $stu->student_id = $request->student_id;
            $stu->Debit = 0.00;
            $stu->credit = $request->Debit;
            $stu->description = $request->description;
            $stu->save();

            DB::commit();
            toastr()->success(trans('message.success'));
            return redirect()->route('ProcessingFee.index');
        }

        catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }

    public function edit($id)
    {
        $ProcessingFee = ProcessingFee::findorFail($id);
        return view('pages.ProcessingFee.edit', compact('ProcessingFee'));
    }


    public function update($request)
    {
        DB::beginTransaction();

        try {
            $pro = ProcessingFee::findorFail($request->id);
            $pro->date = date('Y-m-d');
            $pro->student_id = $request->student_id;
            $pro->amount = $request->Debit;
            $pro->description = $request->description;
            $pro->save();

            $stu = StudentAccount::where('processing_id', $request->id)->first();
            $stu->date = date('Y-m-d');
            $stu->type = 'ProcessingFee';
            $stu->processing_id = $pro->id;
            $stu->student_id = $request->student_id;
            $stu->Debit = 0.00;
            $stu->credit = $request->Debit;
            $stu->description = $request->description;
            $stu->save();

            DB::commit();
            toastr()->success(trans('message.success'));
            return redirect()->route('ProcessingFee.index');
        }

        catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($request)
    {
        try {

            ProcessingFee::destroy($request->id);

            toastr()->error(trans('message.success'));
            return redirect()->route('ProcessingFee.index');
        }

        catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }


}
