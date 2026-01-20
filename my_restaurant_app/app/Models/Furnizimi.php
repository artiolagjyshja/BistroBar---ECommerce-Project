<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Furnizimi extends Model
{
    protected $table = 'furnizime';
    protected $primaryKey = 'furnizimID';
    protected $fillable = ['produktID', 'sasia', 'cmimiBlerjes', 'dataFurnizimit', 'dataSkadences'];
    public $timestamps = false;
}