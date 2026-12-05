<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    protected $table = 'app_notifications';

    protected $fillable = [
        'user_id',
        'admin_id',
        'title',
        'message',
        'type',
        'action_url',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Helper to send an in-app notification to a buyer/user.
     */
    public static function sendToUser(int $userId, string $title, string $message, string $type = 'info', ?string $actionUrl = null): self
    {
        return static::create([
            'user_id'    => $userId,
            'admin_id'   => null,
            'title'      => $title,
            'message'    => $message,
            'type'       => $type,
            'action_url' => $actionUrl,
        ]);
    }

    /**
     * Helper to send an in-app notification to a seller/admin.
     */
    public static function sendToAdmin(int $adminId, string $title, string $message, string $type = 'info', ?string $actionUrl = null): self
    {
        return static::create([
            'admin_id'   => $adminId,
            'user_id'    => null,
            'title'      => $title,
            'message'    => $message,
            'type'       => $type,
            'action_url' => $actionUrl,
        ]);
    }

    /**
     * Legacy send helper targeting users by default.
     */
    public static function send(int $userId, string $title, string $message, string $type = 'info', ?string $actionUrl = null): self
    {
        return static::sendToUser($userId, $title, $message, $type, $actionUrl);
    }
}
