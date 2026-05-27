<?php

namespace App\Models\Commun;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DomainGroup extends Model
{
    use HasFactory;

    protected $table = 'dominio_grupo';
    protected $primaryKey = 'dominio_grupo_id';
    public $timestamps = false;
    /**
     * Relationships
     */
    function dominios()
    {
        return $this->hasMany(Domain::class, 'fk_dominio_grupo_id', 'dominio_grupo_id');
    }
}
