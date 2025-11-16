<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Userp extends Model
{
    use HasFactory;
    protected $fillable =['name','name_family','p_num'];
}
