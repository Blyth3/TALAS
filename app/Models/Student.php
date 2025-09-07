<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Student extends Model
{
 use HasFactory;
 protected $fillable = [
 'studentNumber', 'lname', 'fname', 'mi', 'email', 'contactNumber'
 ];

 // In app/Models/Student.php
public function scopeAlphabetical($query)
{
    return $query->orderBy('lname', 'asc')
                 ->orderBy('fname', 'asc');
}

}