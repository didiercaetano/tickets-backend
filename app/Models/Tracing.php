<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Model;

class Tracing extends Model
{
    use HasAudit, Auditable;

    protected $table = 'seguimientos';
    protected $primaryKey = 'seguimiento_id';
    protected $guarded = ['seguimiento_id'];
}
