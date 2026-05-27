<?php

namespace App\Models\Commun;

use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mail extends Model
{
    use SoftDeletes, HasAudit;

    const DELETED_AT = 'eliminado_el';

    protected $table = 'correos_electronicos';
    protected $primaryKey = 'correo_electronico_id';
    public $timestamps = false;
    public $guarded = [];

    function __construct(
        public string $format,
        public string $title,
        public string $issue,
        public string $body,
        public array $receivers,
        public array $hiddens = []
    ) {
    }
}
