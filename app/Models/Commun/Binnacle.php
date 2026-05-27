<?php

namespace App\Models\Commun;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Binnacle extends Model
{
    use HasFactory;

    protected $table = 'bitacoras';
    protected $primaryKey = 'bitacora_id';
    public $timestamps = false;
    protected $guarded = [];
}
