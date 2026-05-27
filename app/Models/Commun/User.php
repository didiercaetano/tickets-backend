<?php

namespace App\Models\Commun;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\Role;
use App\Models\Assignment;
use App\Models\Box;
use App\Models\Session;
use App\Models\Sucursal;
use App\Traits\Auditable;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, Notifiable, HasRoles, HasAudit, Auditable;

    protected $table = 'usuarios';
    protected $primaryKey = 'pers_id';
    protected $guard_name = 'api';
    protected $guarded = [];
    public $timestamps = false;
    protected array|string $roles = [];
    /**
     * Relationships:Commun
     */
    function organizationalUnit()
    {
        return $this->hasMany(OrganizationalUnit::class, 'uni_org_id', 'fk_sucursal_id');
    }

    function accesos()
    {
        return $this->hasMany(Access::class, 'pers_id', 'pers_id');
    }

    function acceso()
    {
        return $this->hasOne(Access::class, 'pers_id', 'pers_id')->latest('inicio_sesion_el');
    }
    /**
     * Relationships:App
     */
    function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'fk_sucursal_id', 'sucursal_id');
    }

    function sesion()
    {
        return $this->hasOneThrough(
            Session::class,
            Sucursal::class,
            'sucursal_id', //ID primario que va de Sucursal a Usuarios
            'fk_sucursal_id', //Foreign Key en Usuarios
            'fk_sucursal_id', //ID de Usuarios
            'sucursal_id' //ID de Sucursal
        )->whereNull('cerrado_el');
    }

    function asignaciones()
    {
        return $this->hasMany(Assignment::class, 'fk_usuario_id', 'pers_id');
    }

    function asignacion()
    {
        return $this->hasOne(Assignment::class, 'fk_usuario_id', 'pers_id')
            ->latestOfMany('asignacion_id');
    }

    /**
     * Permissions
     */
    function esSuperAdmin()
    {
        return in_array(Role::SUPER_ADMIN->label(), $this->roles);
    }

    function esConsulta()
    {
        return in_array(Role::CONSULTA->label(), $this->roles);
    }
}
