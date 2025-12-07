<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class JadwalFunFootball extends Model
{
    protected $fillable=[
        'tanggal',
        'waktu',
        'nama_lapangan',
        'id_team_posisi',
        'nama_team_1',
        'nama_team_2',
        'durasi_pertandingan',
        'nama_wasit',
        'waktu_babak1',
        'waktu_babak2',
        'status_babak1',
        'status_babak2',
        'status_pertandingan',
    ];
    protected $table = 'jadwal_funfootball';
    protected $primaryKey = 'id_pertandingan';

    public function posisi(){
        return $this->belongsTo(TeamPosisi::class, 'id_team_posisi' ,'id_team_posisi');
    }
    public function scorer(){
        return $this->hasMany(Scorer::class, 'id_pertandingan' ,'id_pertandingan');
    }
    public function user(){
        return $this->belongsTo(User::class, 'id_users' ,'id_users');
    }
    public function lapangan(){
        return $this->belongsTo(DataLapangan::class, 'nama_lapangan' ,'nama_lapangan');
    }
}
