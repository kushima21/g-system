<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'student_tbl';

    protected $fillable = [
        'fname',
        'mname',
        'lname',
        'studentID',
        'department',
        'email',
        'abbreviation',
        'gender',
        'nationality',
        'batch_year',
        'major',
    ];
}
