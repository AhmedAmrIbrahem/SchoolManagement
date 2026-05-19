<?php

namespace App\Repository;

use App\Models\Grade;
use App\Models\promotion;
use App\Models\Student;
use App\Repository\PromotionRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PromotionRepository implements PromotionRepositoryInterface
{
    public function index()
    {
        $Grades = Grade::all();
        return view('pages.students.promotion.index', compact('Grades'));
    }

    public function create()
    {
        $promotions = Promotion::all();
        return view('pages.students.promotion.management', compact('promotions'));
    }

    public function store($request)
    {
        DB::beginTransaction();

        try {
            $students = Student::where('grade_id', $request->grade_id)->where('Classroom_id', $request->classroom_id)->where('section_id', $request->section_id)->where('academic_year', $request->academic_year)->get();

            if ($students->count() < 1) {
                return redirect()->back()->with('error_promotions', __('لاتوجد بيانات في جدول الطلاب'));
            }

            foreach ($students as $student) {
                $ids = explode(",", $student->id);
                Student::whereIn('id', $ids)->update([
                    'grade_id' => $request->grade_id_new,
                    'classroom_id' => $request->classroom_id_new,
                    'section_id' => $request->section_id_new,
                    'academic_year' => $request->academic_year_new,
                ]);

                Promotion::updateOrCreate([
                    'student_id' => $student->id,
                    'from_grade' => $request->grade_id,
                    'from_Classroom' => $request->classroom_id,
                    'from_section' => $request->section_id,
                    'from_academic_year' => $request->academic_year,
                    'to_grade' => $request->grade_id_new,
                    'to_Classroom' => $request->classroom_id_new,
                    'to_section' => $request->section_id_new,
                    'to_academic_year' => $request->academic_year_new,
                ]);
            }

            DB::commit();
            toastr()->success(trans('message.success'));
            return redirect()->back();

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }

    public function destroy($request)
    {
        DB::beginTransaction();

        try {
            if ($request->page_id == 1) {

                $promotions = Promotion::all();

                foreach ($promotions as $promotion) {
                    $ids = explode(",", $promotion->student_id);
                    Student::whereIn('id', $ids)->update([
                        'grade_id' => $promotion->from_grade,
                        'classroom_id' => $promotion->from_Classroom,
                        'section_id' => $promotion->from_section,
                        'academic_year' => $promotion->from_academic_year,
                    ]);

                Promotion::truncate();
                }

                DB::commit();
                toastr()->success(trans('message.delete'));
                return redirect()->back();


            }

            else{
                $promotion = Promotion::findorFail($request->id);
                Student::where('id', $promotion->student_id)->update([
                    'grade_id' => $promotion->from_grade,
                    'classroom_id' => $promotion->from_Classroom,
                    'section_id' => $promotion->from_section,
                    'academic_year' => $promotion->from_academic_year,
                ]);

                Promotion::destroy($request->id);

                DB::commit();
                toastr()->success(trans('message.delete'));
                return redirect()->back();

            }


        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }


}
