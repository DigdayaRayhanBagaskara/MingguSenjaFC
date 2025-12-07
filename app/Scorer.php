<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Scorer extends Model
{
    protected $fillable=[
        'id_pertandingan',
        'username',
        'nama_team',
        'menit'
    ];
    protected $table = 'scorer';
    protected $primaryKey = 'id_scorer';

    public function user(){
        return $this->belongsTo(User::class, 'username' ,'username');
    }
}
