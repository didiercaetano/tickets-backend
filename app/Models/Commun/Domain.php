<?php

namespace App\Models\Commun;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Domain extends Model
{
    use HasFactory;

    protected $table = 'dominios';
    public $timestamps = false;
    protected $primaryKey = 'dominio_id';
    /**
     * Relationships
     */
    function grupo()
    {
        return $this->belongsTo(DomainGroup::class, 'fk_dominio_grupo_id', 'dominio_grupo_id');
    }
}
