<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SchoolClass;

class Student extends Model
{
    protected $fillable = [
        'school_class_id',
        'first_name',
        'last_name',
        'email',
        'date_of_birth',
        'gender',
        'phone',
        'address',
    ];

public function schoolClass()
{
    return $this->belongsTo(SchoolClass::class);
}
}
