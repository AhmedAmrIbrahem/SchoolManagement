<?php

namespace App\Repository;

use App\Http\Traits\AttachFilesTrait;
use App\Interface\LibraryInterface;
use App\Models\Grade;
use App\Models\Image;
use App\Models\Library;
use Illuminate\Support\Facades\DB;

class LibraryRepository implements LibraryInterface
{
    use AttachFilesTrait;

    public function index()
    {
        $books = Library::all();
        return view('pages.library.index',compact('books'));
    }

    public function create()
    {
        $grades = Grade::all();
        return view('pages.library.create',compact('grades'));
    }

    public function store($request)
    {
        DB::beginTransaction();

        try {

            Library::create([
                'title'=>$request->title,
                'Grade_id'=>$request->grade_id,
                'file_name'=>$request->file('file_name')->getClientOriginalName(),
                'Classroom_id'=>$request->classroom_id,
                'section_id'=>$request->section_id,
                'teacher_id'=>1
            ]);

            $this->uploadFile($request,'file_name','library');

            DB::commit();
            toastr()->success(trans('message.success'));
            return redirect()->route('library.index');
        }

        catch (\Exception $exception){
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $exception->getMessage()]);
        }

    }

    public function edit($id)
    {
        $grades = Grade::all();
        $book = library::findorFail($id);
        return view('pages.library.edit',compact('book','grades'));
    }

    public function update($request)
    {
        try {

            $book = library::findorFail($request->id);
            $book->title = $request->title;

            if($request->hasfile('file_name')){

                $this->deleteFile($book->file_name);

                $this->uploadFile($request,'file_name','library');

                $file_name_new = $request->file('file_name')->getClientOriginalName();
                $book->file_name = $book->file_name !== $file_name_new ? $file_name_new : $book->file_name;
            }

            $book->Grade_id = $request->grade_id;
            $book->classroom_id = $request->classroom_id;
            $book->section_id = $request->section_id;
            $book->teacher_id = 1;
            $book->save();

            toastr()->success(trans('message.update'));
            return redirect()->route('library.index');

        } catch (\Exception $e) {

            return redirect()->back()->with(['error' => $e->getMessage()]);
        }
    }



    public function destroy($request)
    {
        $this->deleteFile($request->file_name);
        library::destroy($request->id);
        toastr()->success(trans('message.delete'));
        return redirect()->route('library.index');
    }



    public function downloadAttachment($filename)
    {
        return response()->download(public_path('attachments/library/'.$filename));
    }
}
