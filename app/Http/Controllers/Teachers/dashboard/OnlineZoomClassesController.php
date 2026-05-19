<?php

namespace App\Http\Controllers\Teachers\dashboard;

use App\Http\Controllers\Controller;
use App\Http\Traits\MeetingZoomTrait;
use App\Models\Grade;
use App\Models\OnlineClasse;
use Illuminate\Http\Request;
use MacsiDigital\Zoom\Facades\Zoom;

class OnlineZoomClassesController extends Controller
{

    use MeetingZoomTrait;

    public function index()
    {
        $online_classes = OnlineClasse::where('created_by',auth()->user()->email)->get();
        return view('pages.Teachers.dashboard.online_classes.index',compact('online_classes'));
    }

    public function create()
    {
        $Grades = Grade::all();
        return view('pages.Teachers.dashboard.online_classes.add',compact('Grades'));
    }


    public function store(Request $request)
    {
        $meeting = $this->createMeeting($request);

        OnlineClasse::create([
            'integration' => true,
            'Grade_id' => $request->grade_id,
            'Classroom_id' => $request->classroom_id,
            'section_id' => $request->section_id,
            'start_at' => $request->start_time,
            'topic' => $request->topic,
            'duration' => $meeting->duration,
            'password' => $meeting->password,
            'start_url' => $meeting->start_url,
            'join_url' => $meeting->join_url,
            'created_by'=>auth()->user()->email,
            'meeting_id' => $meeting->id,
        ]);

        toastr()->success(trans('message.success'));
        return redirect()->route('online_classes.index');
    }

    public function indirectCreate()
    {
        $Grades = Grade::all();
        return view('pages.Teachers.dashboard.online_classes.indirect', compact('Grades'));
    }

    public function storeIndirect()
    {
        OnlineClasse::create([
            'integration' => false,
            'Grade_id'=>request('grade_id'),
            'Classroom_id'=>request('classroom_id'),
            'section_id'=>request('section_id'),
            'created_by'=>auth()->user()->email,
            'meeting_id'=>request('meeting_id'),
            'topic'=>request('topic'),
            'start_at'=>request('start_time'),
            'duration'=>request('duration'),
            'password'=>request('password'),
            'start_url'=>request('start_url'),
            'join_url'=>request('join_url'),
        ]);

        toastr()->success(trans('message.success'));
        return redirect()->route('online_classes.index');
    }

    public function destroy(Request $request)
    {
        try {

            $info = OnlineClasse::find($request->id);

            if($info->integration == true){
                $meeting = Zoom::meeting()->find($request->meeting_id);
                $meeting->delete();
                // online_classe::where('meeting_id', $request->id)->delete();
                OnlineClasse::destroy($request->id);
            }
            else{
                // online_classe::where('meeting_id', $request->id)->delete();
                OnlineClasse::destroy($request->id);
            }

            toastr()->success(trans('message.delete'));
            return redirect()->route('online_classes.index');
        }
        catch (\Exception $e) {
            return redirect()->back()->with(['error' => $e->getMessage()]);
        }

    }



}
