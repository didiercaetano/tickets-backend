<?php

namespace App\Models\Commun;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class System extends Model
{
    use HasApiTokens;
    const DELETED_AT = 'eliminado_el';

    protected $table = 'sistemas';
    protected $primaryKey = 'sistema_id';
    public $timestamps = false;
    public $guarded = [];
}
