<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens,HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role',
        'imei_device',
        'is_locked',
        'last_login'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
            'is_locked' => 'boolean',
            'last_login' => 'datetime',
        ];
    }

    // app/Models/User.php
    public function cuti()
    {
        return $this->hasMany(Cuti::class);
    }

    /**
     * Get all attendance records for the user.
     */
    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    /**
     * Get the pegawai record associated with this user.
     */
    public function pegawai()
    {
        return $this->hasOne(Pegawai::class, 'nik', 'username');
    }
}
