<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class SuperAdmin extends Authenticatable
{
    use Notifiable, HasFactory;

    protected $table = 'super_admins';

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function appNotifications()
    {
        return $this->hasMany(AppNotification::class)->whereNull('user_id')->whereNull('admin_id');
    }

    public function unreadNotificationsCount(): int
    {
        return 0;
    }
}
