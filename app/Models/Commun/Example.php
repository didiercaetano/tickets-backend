<?php

namespace App\Models\Commun;

use Illuminate\Database\Eloquent\Model;

class Example extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'example_id';
    protected $guarded = ['example_id'];

    function adjuntos()
    {
        return $this->hasMany(Attached::class, 'fk_example_id', 'example_id');
    }
}
