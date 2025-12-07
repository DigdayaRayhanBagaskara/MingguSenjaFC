<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Posisi extends Model
{
    protected $fillable=[
        'keterangan'
    ];
    protected $table = 'posisi';
    protected $primaryKey = 'id_posisi';
}
