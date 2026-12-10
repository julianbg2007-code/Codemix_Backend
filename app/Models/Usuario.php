<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Usuario extends Authenticatable implements JWTSubject
{
    use HasFactory, SoftDeletes;

    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuario';

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'estado',
        'intentos',
        'id_rol',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Nombre del rol del usuario
    public function getRolName(): ?string
    {
        return $this->rol?->nombre_rol;
    }

    // Identificador del usuario para JWT
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    // Información adicional del token
    public function getJWTCustomClaims(): array
    {
        return [
            'rol' => $this->getRolName(),
        ];
    }

    // Obtener los permisos del usuario
    public function getPermissions(): array
    {
        return $this->rol?->permissions() ?? [];
    }

    // Comprobar si tiene un permiso
    public function hasPermission(string $permission): bool
    {
        $permissions = $this->getPermissions();

        return in_array('*', $permissions, true)
            || in_array($permission, $permissions, true);
    }

    // Comprobar si tiene un rol
    public function hasRol(string $rol): bool
    {
        return $this->getRolName() === $rol;
    }

    // Relación con roles
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }

    public function usuario()
    {
        return $this->hasMany(Usuario::class, 'id_usuario');
    }

    public function compra()
    {
        return $this->hasMany(Compra::class, 'id_usuario');
    }

    public function venta()
    {
        return $this->hasMany(Venta::class, 'id_usuario');
    }

    public function movimientoStock()
    {
        return $this->hasMany(MovimientoStock::class, 'id_usuario');
    }

    public function notificacion()
    {
        return $this->hasMany(Notificacion::class, 'id_usuario');
    }

    public function recuperacionContrasena()
    {
        return $this->hasMany(
            RecuperacionContrasena::class,
            'id_usuario'
        );
    }

    public function reporte()
    {
        return $this->hasMany(Reporte::class, 'id_usuario');
    }
}
