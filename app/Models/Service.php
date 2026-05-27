<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, HasAudit, SoftDeletes, Auditable;

    protected $table = 'servicios';
    protected $primaryKey = 'servicio_id';
    protected $guarded = ['servicio_id'];
    protected $hidden = ['eliminado_el'];
}
