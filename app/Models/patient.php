<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class patient extends Model
{
    protected $fillable = ['name','age','medical_history',
    'drugs','analysis','radiology','visit_date'];
}
