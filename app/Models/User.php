<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nama_user', 'email_user', 'password_user', 'role'])]
#[Hidden(['password_user'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    /**
     * Override kolom password default untuk autentikasi Laravel.
     */
    public function getAuthPassword(): string
    {
        return $this->password_user;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password_user' => 'hashed',
        ];
    }

    /**
     * Mencari user berdasarkan kolom tertentu (default: email_user).
     */
    public static function findByEmail(string $value, string $field = 'email_user'): ?self
    {
        return self::where($field, $value)->first();
    }
}
