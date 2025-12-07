<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DataLapangan extends Model
{
    protected $fillable=['nama_lapangan','jenis_token'];
    protected $table = 'data_lapangan';
    protected $primaryKey = 'id_lapangan';
}
