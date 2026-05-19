<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Fee extends Model
{
    use HasFactory,HasTranslations;
    protected $table = 'fees';
    protected $fillable = ['title','description','year','classroom_id','amount','grade_id','Fee_type'];
    public $translatable = ['title'];


    public function grade(){
        return $this->belongsTo(Grade::class,'grade_id');
    }

    public function classroom(){
        return $this->belongsTo(Classroom::class,'classroom_id');
    }}
