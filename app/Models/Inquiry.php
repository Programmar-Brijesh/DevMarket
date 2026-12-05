<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_type',
        'user_id',
        'name',
        'email',
        'target_type',
        'admin_id',
        'project_id',
        'subject',
        'message',
        'status',
        'reply',
        'replied_at',
    ];

    protected $casts = [
        'replied_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function messages()
    {
        return $this->hasMany(InquiryMessage::class)->oldest();
    }

    /**
     * Get combined chronological chat thread messages without losing any history.
     */
    public function getConversationAttribute()
    {
        $items = collect();

        // Always query fresh messages to avoid Eloquent relation cache issues
        $messagesList = $this->messages()->get();

        // 1. Initial message from user/sender
        $items->push((object)[
            'id'          => 'init_' . $this->id,
            'sender_type' => $this->sender_type ?? 'user',
            'sender_id'   => $this->user_id,
            'sender_name' => $this->name ?: 'Customer',
            'message'     => $this->message,
            'created_at'  => $this->created_at,
        ]);

        // 2. Legacy single reply column check
        if (!empty($this->reply)) {
            $alreadyExistsInMessages = $messagesList->contains(function ($m) {
                return trim((string)$m->message) === trim((string)$this->reply);
            });

            if (!$alreadyExistsInMessages) {
                $replySenderName = $this->admin ? $this->admin->name : ($this->target_type === 'superadmin' ? 'SuperAdmin Support' : 'Seller Admin');
                $replySenderType = $this->target_type === 'superadmin' ? 'superadmin' : 'admin';

                $items->push((object)[
                    'id'          => 'legacy_reply_' . $this->id,
                    'sender_type' => $replySenderType,
                    'sender_id'   => $this->admin_id,
                    'sender_name' => $replySenderName,
                    'message'     => $this->reply,
                    'created_at'  => $this->replied_at ?? $this->updated_at,
                ]);
            }
        }

        // 3. Threaded inquiry messages
        foreach ($messagesList as $msg) {
            $senderName = $msg->sender_name;
            if (empty($senderName)) {
                if ($msg->sender_type === 'admin') {
                    $senderName = $this->admin ? $this->admin->name : 'Seller Admin';
                } elseif ($msg->sender_type === 'superadmin') {
                    $senderName = 'SuperAdmin Support';
                } else {
                    $senderName = $this->name ?: 'Customer';
                }
            }

            $items->push((object)[
                'id'          => $msg->id,
                'sender_type' => $msg->sender_type,
                'sender_id'   => $msg->sender_id,
                'sender_name' => $senderName,
                'message'     => $msg->message,
                'created_at'  => $msg->created_at,
            ]);
        }

        return $items->sortBy(function ($item) {
            return \Carbon\Carbon::parse($item->created_at)->timestamp;
        })->values();
    }

    /**
     * Get the last message preview for ticket sidebar list.
     */
    public function getLastMessagePreviewAttribute()
    {
        $conversation = $this->conversation;
        if ($conversation->isNotEmpty()) {
            return $conversation->last();
        }
        return (object)[
            'sender_name' => $this->name,
            'message'     => $this->message,
            'created_at'  => $this->created_at,
        ];
    }
}
