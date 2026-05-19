<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Classroom extends Model
{
    use HasFactory;
    use HasTranslations;
    protected $fillable = ['name_classroom','grade_id'];
    public array $translatable = ['name_classroom'];


    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }
}
