<?php

namespace App\Repository;

use App\Http\Traits\AttachFilesTrait;
use App\Interface\SettingInterface;
use App\Models\Setting;

class SettingRepository implements SettingInterface
{
    use AttachFilesTrait;

    public function index()
    {
        $collection = Setting::all();
        $setting['setting'] = $collection->flatMap(function ($collection) {
            return [$collection->key => $collection->value];
        });
        return view('pages.setting.index', $setting);
    }

    public function update($request)
    {
        $info = $request->except(['_token', '_method','logo']);
        foreach ($info as $key => $value) {
            Setting::where('key', $key)->update(['value' => $value]);
        }

        if($request->hasFile('logo')){
            $logo_name = $request->file('logo')->getClientOriginalName();
            Setting::where('key', 'logo')->update(['value' => $logo_name]);
            $this->uploadFile($request, 'logo','logo');
        }

        toastr()->success(trans('message.success'));
        return redirect()->route('settings.index');
    }
}
