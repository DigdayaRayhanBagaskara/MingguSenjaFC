<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TeamPosisi extends Model
{
    protected $fillable=[
        'id_team_posisi',
        'team1_p001',
        'team1_p002',
        'team1_p003',
        'team1_p004',
        'team1_p005',
        'team1_p006',
        'team1_p007',
        'team1_p008',
        'team1_p009',
        'team1_p010',
        'team1_p011',
        'team2_p001',
        'team2_p002',
        'team2_p003',
        'team2_p004',
        'team2_p005',
        'team2_p006',
        'team2_p007',
        'team2_p008',
        'team2_p009',
        'team2_p010',
        'team2_p011',
    ];
    protected $table = 'team_posisi';
    protected $primaryKey = 'id_team_posisi';

    public function jadwal(){
        return $this->belongsTo(JadwalFunFootball::class, 'id_team_posisi' ,'id_team_posisi');
    }
}
