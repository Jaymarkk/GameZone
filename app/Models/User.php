<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\GameZoneVerifyEmail;
use App\Notifications\GameZoneResetPassword;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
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

    /**
     * Send custom GameZone email verification notification.
     */
    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new GameZoneVerifyEmail());
    }

    /**
     * Send custom GameZone password reset notification.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new GameZoneResetPassword($token));
    }
}
