<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DataTeam extends Model
{
    protected $fillable=['nama_team'];
    protected $table = 'data_team';
    protected $primaryKey = 'id_team';
}
