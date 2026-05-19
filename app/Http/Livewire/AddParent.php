<?php

namespace App\Http\Livewire;

use App\Models\Image;
use App\Models\Nationalitie;
use App\Models\ParentAttachment;
use App\Models\Parents;
use App\Models\Religion;
use App\Models\Type_Blood;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class AddParent extends Component
{

    use WithFileUploads;

    public $currentStep = 1,
        $successMessage = '',
        $catchError,
        $photos,
        $updateMode = false,
        $show_table = true,$Parent_id,


        // Father_INPUTS
        $Email,$Password,$Name_Father,
        $Name_Father_en,$Job_Father,$Job_Father_en,
        $National_ID_Father,$Passport_ID_Father,
        $Phone_Father,$Nationality_Father_id,
        $Blood_Type_Father_id,$Religion_Father_id,$Address_Father,

    // Mother_INPUTS
        $Name_Mother, $Name_Mother_en,
        $National_ID_Mother, $Passport_ID_Mother,
        $Phone_Mother, $Job_Mother, $Job_Mother_en,
        $Nationality_Mother_id, $Blood_Type_Mother_id,
        $Address_Mother, $Religion_Mother_id;



    public function updated($propertyName)
    {
        $this->validateOnly($propertyName,[
            'Email' => 'required|email',
            'National_ID_Father' => 'required|string|min:10|max:10|regex:/[0-9]{9}/',
            'Passport_ID_Father' => 'min:10|max:10',
            'Phone_Father' => 'regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'National_ID_Mother' => 'required|string|min:10|max:10|regex:/[0-9]{9}/',
            'Passport_ID_Mother' => 'min:10|max:10',
            'Phone_Mother' => 'regex:/^([0-9\s\-\+\(\)]*)$/|min:10'
        ]);
    }



    public function render()
    {
        return view('livewire.add-parent',[
            'Nationalities'=>Nationalitie::all(),
            'Type_Bloods'=>Type_Blood::all(),
            'Religions'=>Religion::all(),
            'my_parents' => Parents::all(),
        ]);

    }

    public function firstStepSubmit(){

        $this->validate([
            'Email'=>'required',
            'Password'=>'required',
            'Name_Father'=>'required',
            'Name_Father_en'=>'required',
            'Job_Father'=>'required',
            'Job_Father_en'=>'required',
            'National_ID_Father' => 'required|unique:parents,National_ID_Father,' . $this->id,
            'Passport_ID_Father' => 'required|unique:parents,Passport_ID_Father,' . $this->id,
            'Phone_Father' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'Nationality_Father_id'=>'required',
            'Blood_Type_Father_id'=>'required',
            'Religion_Father_id'=>'required',
            'Address_Father'=>'required',
        ]);
        $this->currentStep = 2;
    }

    public function back($step){
        $this->currentStep = $step;
    }

    public function secondStepSubmit(){

        $this->validate([
            'Name_Mother' => 'required',
            'Name_Mother_en' => 'required',
            'National_ID_Mother' => 'required|unique:parents,National_ID_Mother,' . $this->id,
            'Passport_ID_Mother' => 'required|unique:parents,Passport_ID_Mother,' . $this->id,
            'Phone_Mother' => 'required',
            'Job_Mother' => 'required',
            'Job_Mother_en' => 'required',
            'Nationality_Mother_id' => 'required',
            'Blood_Type_Mother_id' => 'required',
            'Religion_Mother_id' => 'required',
            'Address_Mother' => 'required',
        ]);

        $this->currentStep = 3;
    }

    public function showformadd(){
        $this->show_table = false;
    }

    
    public function submitForm(){

        try {
            $parent = new Parents();
            $parent->Email = $this->Email;
            $parent->Password = Hash::make($this->Password);
            $parent->Name_Father = ['en' => $this->Name_Father_en, 'ar' => $this->Name_Father];
            $parent->National_ID_Father = $this->National_ID_Father;
            $parent->Passport_ID_Father = $this->Passport_ID_Father;
            $parent->Phone_Father = $this->Phone_Father;
            $parent->Job_Father = ['en' => $this->Job_Father_en, 'ar' => $this->Job_Father];
            $parent->Nationality_Father_id = $this->Nationality_Father_id;
            $parent->Blood_Type_Father_id = $this->Blood_Type_Father_id;
            $parent->Religion_Father_id = $this->Religion_Father_id;
            $parent->Address_Father = $this->Address_Father;

            // Mother_INPUTS
            $parent->Name_Mother = ['en' => $this->Name_Mother_en, 'ar' => $this->Name_Mother];
            $parent->National_ID_Mother = $this->National_ID_Mother;
            $parent->Phone_Mother = $this->Phone_Mother;
            $parent->Job_Mother = ['en' => $this->Job_Mother_en, 'ar' => $this->Job_Mother];
            $parent->Passport_ID_Mother = $this->Passport_ID_Mother;
            $parent->Nationality_Mother_id = $this->Nationality_Mother_id;
            $parent->Blood_Type_Mother_id = $this->Blood_Type_Mother_id;
            $parent->Religion_Mother_id = $this->Religion_Mother_id;
            $parent->Address_Mother = $this->Address_Mother;
            $parent->save();

//            if (!empty($this->photos)){
//                foreach ($this->photos as $photo){
//                    $photo->storeAs($this->National_ID_Father, $photo->getClientOriginalName(), $disk = 'parent_attachments');
//
//                    ParentAttachment::create([
//                       'file_name' => $photo->getClientOriginalName(),
//                       'parent_id' => Parents::latest()->first()->id,
//                    ]);
//                }
//            }

            if (!empty($this->photos)){
                foreach ($this->photos as $file){
                    $name = $file->getClientOriginalName();
                    $file->storeAs('attachments/Parents/'.$parent->Name_Father,$name,'upload_attachments');

                    $images = new Image();
                    $images->filename = $name;
                    $images->imageable_id = $parent->id;
                    $images->imageable_type = 'App\Models\Parents';
                    $images->save();
                }
            }
            $this->successMessage = trans('message.success');
            $this->clearForm();
            return redirect()->to('/add_parent');

        }

        catch (\Exception $e) {
            $this->catchError = $e->getMessage();
        }

    }

    public function edit($id)
    {
        $this->show_table = false;
        $this->updateMode = true;

        $my_parent = Parents::where('id', $id)->first();
        $this->Parent_id = $id;
        $this->Email = $my_parent->email;
        $this->Password = $my_parent->password;
        $this->Name_Father = $my_parent->getTranslation('Name_Father', 'ar');
        $this->Name_Father_en = $my_parent->getTranslation('Name_Father', 'en');
        $this->Job_Father = $my_parent->getTranslation('Job_Father', 'ar');
        $this->Job_Father_en = $my_parent->getTranslation('Job_Father', 'en');
        $this->National_ID_Father = $my_parent->National_ID_Father;
        $this->Passport_ID_Father = $my_parent->Passport_ID_Father;
        $this->Phone_Father = $my_parent->Phone_Father;
        $this->Nationality_Father_id = $my_parent->Nationality_Father_id;
        $this->Blood_Type_Father_id = $my_parent->Blood_Type_Father_id;
        $this->Religion_Father_id = $my_parent->Religion_Father_id;
        $this->Address_Father = $my_parent->Address_Father;


        $this->Name_Mother = $my_parent->getTranslation('Name_Mother', 'ar');
        $this->Name_Mother_en = $my_parent->getTranslation('Name_Father', 'en');
        $this->Job_Mother = $my_parent->getTranslation('Job_Mother', 'ar');;
        $this->Job_Mother_en = $my_parent->getTranslation('Job_Mother', 'en');
        $this->National_ID_Mother =$my_parent->National_ID_Mother;
        $this->Passport_ID_Mother = $my_parent->Passport_ID_Mother;
        $this->Phone_Mother = $my_parent->Phone_Mother;
        $this->Nationality_Mother_id = $my_parent->Nationality_Mother_id;
        $this->Blood_Type_Mother_id = $my_parent->Blood_Type_Mother_id;
        $this->Address_Mother =$my_parent->Address_Mother;
        $this->Religion_Mother_id =$my_parent->Religion_Mother_id;
    }

    public function firstStepSubmit_edit()
    {
        $this->updateMode = true;
        $this->currentStep = 2;
    }

    public function secondStepSubmit_edit()
    {
        $this->updateMode = true;
        $this->currentStep = 3;
    }

    public function submitForm_edit()
    {
        if ($this->Parent_id){
            $parent = Parents::find($this->Parent_id);
            $parent->update([
                'Passport_ID_Father' => $this->Passport_ID_Father,
                'National_ID_Father' => $this->National_ID_Father,
            ]);
        }
        return redirect()->to('/add_parent');
    }

    public function delete($id){

        $parent = Parents::findOrFail($id);

        $attachments = ParentAttachment::where('parent_id', $id)->get();

        foreach ($attachments as $attachment) {
            Storage::disk('parent_attachments')->delete(
                $parent->National_ID_Father . '/' . $attachment->file_name
            );
        }

        ParentAttachment::where('parent_id', $id)->delete();

        $parent->delete();

        Storage::disk('parent_attachments')->deleteDirectory($parent->National_ID_Father);

        toastr()->success(trans('message.delete'));

        return redirect()->to('/add_parent');

    }


    public function clearForm(){
        $this->Email = '';
        $this->Password = '';
        $this->Name_Father = '';
        $this->Job_Father = '';
        $this->Job_Father_en = '';
        $this->Name_Father_en = '';
        $this->National_ID_Father ='';
        $this->Passport_ID_Father = '';
        $this->Phone_Father = '';
        $this->Nationality_Father_id = '';
        $this->Blood_Type_Father_id = '';
        $this->Address_Father ='';
        $this->Religion_Father_id ='';

        $this->Name_Mother = '';
        $this->Job_Mother = '';
        $this->Job_Mother_en = '';
        $this->Name_Mother_en = '';
        $this->National_ID_Mother ='';
        $this->Passport_ID_Mother = '';
        $this->Phone_Mother = '';
        $this->Nationality_Mother_id = '';
        $this->Blood_Type_Mother_id = '';
        $this->Address_Mother ='';
        $this->Religion_Mother_id ='';
    }

}
