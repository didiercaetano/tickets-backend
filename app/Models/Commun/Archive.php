<?php

namespace App\Models\Commun;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Archive extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    const DELETED_AT = 'eliminado_el';
    protected $table = 'archivos';
    public $timestamps = false;
    protected $guarded = ['archivo_id'];
    protected $hidden = ['eliminado_el'];

    protected $primaryKey = 'archivo_id';
}
