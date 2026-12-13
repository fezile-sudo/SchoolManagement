<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $fillable = [
    'name',
    'academic_year',
];

public function students()
{
    return $this->hasMany(Student::class);
}
}
