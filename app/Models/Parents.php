<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Translatable\HasTranslations;
use Database\Factories\ParentFactory;


class Parents extends Authenticatable
{
    use HasFactory;
    use HasTranslations;

    public $translatable = ['Name_Father','Job_Father','Name_Mother','Job_Mother'];
    protected $guarded=[];

    protected static function newFactory()
    {
        return ParentFactory::new();
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }
}
