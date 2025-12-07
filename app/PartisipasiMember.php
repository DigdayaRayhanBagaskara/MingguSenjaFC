<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\User;

class PartisipasiMember extends Model
{
    protected $fillable =[
        'username',
        'gold',
        'silver',
        'tanggal_partisipasi',
        'hari_partisipasi',
        'status_pembayaran',
        'waktu_partisipasi',
        'jumlah_token',
        'nominal_pembayaran',
        'metode_pembayaran',
        'bukti_pembayaran',
    ];
    protected $table = 'partisipasi_member';
    protected $primaryKey = 'id_partisipasi';
    public function user(){
        return $this->belongsTo(User::class, 'username' ,'username');
    }
}
