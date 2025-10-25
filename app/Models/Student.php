<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = ['name','email'];

    public function courses()
    {
        return $this->belongsToMany(Course::class);
    }
}

