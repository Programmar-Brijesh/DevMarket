<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\MustVerifyEmail;

class Admin extends Authenticatable implements MustVerifyEmailContract
{
    use Notifiable, HasFactory, MustVerifyEmail;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'status',
        'email_verified_at',
        'avatar',
        'headline',
        'phone',
        'location',
        'bio',
        'website',
        'github',
        'twitter',
        'linkedin',
        'upi_id',
        'upi_name',
        'upi_qr_code',
        'payment_instructions',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /**
     * Projects uploaded by this admin.
     */
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Whether this admin is fully active and allowed to sell.
     */
    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Whether this admin is pending approval.
     */
    public function getIsPendingAttribute(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Returns the uppercase first initial for the avatar.
     */
    public function getAvatarInitialAttribute(): string
    {
        return strtoupper(substr($this->name, 0, 1));
    }

    /**
     * Returns the resolved avatar image URL or null if fallback to initial.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        if (!$this->avatar) {
            return null;
        }

        if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
            return $this->avatar;
        }

        return asset('storage/' . $this->avatar);
    }

    /**
     * Returns the resolved UPI QR Code image URL or null if fallback.
     */
    public function getUpiQrCodeUrlAttribute(): ?string
    {
        if (!$this->upi_qr_code) {
            return null;
        }

        if (str_starts_with($this->upi_qr_code, 'http://') || str_starts_with($this->upi_qr_code, 'https://')) {
            return $this->upi_qr_code;
        }

        return asset('storage/' . $this->upi_qr_code);
    }

    /**
     * In-app notifications sent to this seller admin.
     */
    public function appNotifications()
    {
        return $this->hasMany(AppNotification::class)->whereNull('user_id');
    }

    public function unreadNotificationsCount(): int
    {
        return $this->appNotifications()->whereNull('read_at')->count();
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }
}
