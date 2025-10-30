<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_photos',
        'profile_photo',
        'whatsapp',
        'dni',
        'fecha_nacimiento',
        'role_id',
        'course_id',
    ];
    //relacion con rol
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    //relacion con cursos
    public function course()
{
    return $this->belongsTo(Course::class);
}
//relacion con redes sociales

    public function socialProfiles()
{
    return $this->hasMany(\App\Models\SocialProfile::class);
}

    /**
     * Compatibilidad: devolver valor de `profile_photo` o `profile_photos`.
     * Esto permite que las vistas sigan usando `profile_photo` incluso si la
     * migración/modelo cambiaron a `profile_photos`.
     */
    public function getProfilePhotoAttribute(): ?string
    {
        if (!empty($this->attributes['profile_photo'])) {
            return $this->attributes['profile_photo'];
        }

        if (!empty($this->attributes['profile_photos'])) {
            return $this->attributes['profile_photos'];
        }

        return null;
    }

    /**
     * Devuelve la URL pública de la foto de perfil (asset('storage/...'))
     * o null si no hay ninguna. Normaliza valores con o sin 'storage/' y
     * elimina barras iniciales.
     */
    public function getProfilePhotoUrlAttribute(): ?string
    {
        $path = $this->profile_photo;
        if (empty($path)) return null;

        // eliminar barra inicial
        $path = ltrim($path, '/');

        // si el path incluye 'storage/' al inicio, quitarlo
        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        return asset('storage/' . $path);
    }


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relación hasOne para socialProfile (singular)
    public function socialProfile()
    {
        return $this->hasOne(\App\Models\SocialProfile::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}