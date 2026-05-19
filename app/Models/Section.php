<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Spatie\Translatable\HasTranslations;

class Section extends Model
{
    use HasFactory;
    use HasTranslations;

    protected $fillable = ['name_section','status','grade_id','classroom_id'];
    public array $translatable = ['name_section'];

    public function classrooms(){
        return $this->belongsTo(Classroom::class,'classroom_id');
    }

    public function Grades()
    {
        return $this->belongsTo(Grade::class,'grade_id');
    }

    public function teachers()
    {
        return $this->belongsToMany('App\Models\Teacher','teacher_section');
    }
}
