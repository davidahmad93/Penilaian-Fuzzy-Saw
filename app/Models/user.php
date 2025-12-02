<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Atribut yang bisa diisi secara massal.
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'email',
        'divisi',
        'Jabatan',
        'password',
    ];

    /**
     * Atribut yang harus disembunyikan.
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Atribut yang harus di-cast.
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /**
     *
     * @return bool
     */
    public function isAdmin(): bool
    {

        return $this->Jabatan === 'Admin';
    }

    /**
     *
     * @return bool
     */
    public function isKabag(): bool
    {

        return $this->Jabatan === 'Kabag';
    }
}