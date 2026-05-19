<?php

namespace App\Models;

use App\Models\Grade;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    use SoftDeletes,HasTranslations;

    public $translatable = ['name'];
    protected $guarded = [];

    public function gender(){
        return $this->belongsTo(Gender::class, 'gender_id');
    }

    public function grade(){
        return $this->belongsTo(Grade::class, 'Grade_id');
    }

    public function classroom(){
        return $this->belongsTo(Classroom::class, 'Classroom_id');
    }

    public function section(){
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function Nationalitie(){
        return $this->belongsTo(Nationalitie::class, 'nationality_id');
    }

    public function Parents(){
        return $this->belongsTo(Parents::class, 'parent_id');
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function student_account()
    {
        return $this->hasMany(StudentAccount::class, 'student_id');
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }
}
