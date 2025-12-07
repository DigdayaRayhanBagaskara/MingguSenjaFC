<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DataWaktu extends Model
{
    protected $fillable=['durasi_pertandingan'];
    protected $table = 'data_waktu';
    protected $primaryKey = 'id_durasi';
}
