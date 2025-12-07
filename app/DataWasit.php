<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DataWasit extends Model
{
    protected $fillable=['nama_wasit'];
    protected $table = 'data_wasit';
    protected $primaryKey = 'id_wasit';
}
