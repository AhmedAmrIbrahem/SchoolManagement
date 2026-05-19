<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Quizze extends Model
{
    use HasFactory,HasTranslations;
    protected $table = 'quizzes';
    public $translatable = ['name'];
    protected $fillable = ['classroom_id', 'name', 'grade_id', 'teacher_id','section_id','subject_id',];

    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function section(){
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function subject(){
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function degree()
    {
        return $this->hasMany('App\Models\Degree');
    }
}
