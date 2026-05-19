<?php

namespace App\Http\Controllers\Students;

use App\Http\Controllers\Controller;
use App\Http\Traits\MeetingZoomTrait;
use App\Interface\OnlineClasseInterface;
use App\Models\Grade;
use App\Models\OnlineClasse;
use Illuminate\Http\Request;

class OnlineClasseController extends Controller
{

    protected $OnlineClasse;

    public function __construct(OnlineClasseInterface $OnlineClasse)
    {
        $this->OnlineClasse = $OnlineClasse;
    }

    use MeetingZoomTrait;

    public function index()
    {
        return $this->OnlineClasse->index();
    }

    public function create()
    {
        return $this->OnlineClasse->create();
    }

    public function indirectCreate()
    {
        return $this->OnlineClasse->indirectCreate();
    }

    public function storeIndirect()
    {
        return $this->OnlineClasse->storeIndirect();
    }


    public function store(Request $request)
    {
       return $this->OnlineClasse->store($request);
    }


    public function show(OnlineClasse $onlineClasse)
    {
        //
    }


    public function edit(OnlineClasse $onlineClasse)
    {
        //
    }


    public function update(Request $request, OnlineClasse $onlineClasse)
    {
        //
    }


    public function destroy(Request $request)
    {
        return $this->OnlineClasse->destroy($request);
    }
}
