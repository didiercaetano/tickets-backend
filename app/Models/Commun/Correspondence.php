<?php

namespace App\Models\Commun;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Correspondence extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    const DELETED_AT = 'eliminado_el';
    protected $table = 'correspondencias';
    public $timestamps = false;
    protected $guarded = ['correspondencia_id'];
    protected $hidden = ['eliminado_el'];
    protected $primaryKey = 'correspondencia_id';
}
