<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification; // 👈 corregido
use App\Traits\Auditable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, Auditable;

    protected $fillable = [
        'nombre',
        'ap_paterno',
        'ap_materno',
        'email',
        'password',
        'telefono'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Roles::class, 'roles_usuarios', 'id_user', 'id_rol');
    }

    public function hasRole($role)
    {
        return $this->roles()->where('estado', 1)->get()->contains('nombre', $role);
    }

    public function hasPermiso($nombrePermiso)
    {
        foreach ($this->roles()->where('estado', 1)->get() as $rol) {
            if ($rol->permisos()->where('estado', 1)->get()->contains('nombre', $nombrePermiso)) {
                return true;
            }
        }
        return false;
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }
    /**
     * Retorna la imagen/avatar para el menú superior de AdminLTE.
     */
    public function adminlte_image()
    {
        // Genera un avatar bonito con las iniciales de tu nombre automáticamente
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nombre . ' ' . $this->ap_paterno) . '&background=0D8ABC&color=fff&rounded=true';
    }

    /**
     * Retorna la descripción (o rol) para el menú superior.
     */
    public function adminlte_desc()
    {
        // Mostrará el correo electrónico debajo del nombre
        return $this->nombre . ' ' . $this->ap_paterno . " (" . $this->email.")";
    }

    /**
     * Retorna la URL del perfil.
     */
    public function adminlte_profile_url()
    {
        // Si tienes una ruta para el perfil, ponla aquí (ej. 'perfil')
        // Por ahora la dejamos apuntando a '#' para que no rompa si no la tienes
        return '#';
    }
}