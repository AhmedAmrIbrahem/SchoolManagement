<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Degree extends Model
{
    use HasFactory;

    protected $table = 'degrees';
    protected $fillable = ['quizze_id', 'student_id', 'date','question_id','score','abuse'];

    public function quizze()
    {
        return $this->belongsTo('App\Models\Quizze', 'quizze_id');
    }

    public function student(){
        return $this->belongsTo('App\Models\Student', 'student_id');
    }
}
