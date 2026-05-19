<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Question extends Model
{
    use HasFactory,HasTranslations;
    public $translatable = ['title'];
    protected $fillable = ['answers','title','right_answer','score','quizze_id'];


    public function quizze(){
        return $this->belongsTo(Quizze::class,'quizze_id');
    }


}
