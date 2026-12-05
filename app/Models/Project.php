<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'category_id',
        'admin_id',
        'title',
        'slug',
        'technology',
        'project_type',
        'short_description',
        'description',
        'price',
        'discount_price',
        'thumbnail',
        'gallery_images',
        'project_file',
        'documentation',
        'features',
        'requirements',
        'demo_url',
        'github_url',
        'video_url',
        'tags',
        'status',
        'approval_status',
        'featured',
    ];

    protected $hidden = [
        'project_file',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'features' => 'array',
        'tags' => 'array',
        'featured' => 'boolean',

        // Better for money values
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
    ];

    /**
     * Category Relationship
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Admin Relationship
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function downloads()
    {
        return $this->hasManyThrough(Download::class, OrderItem::class);
    }


    public function getEffectivePriceAttribute()
    {
        return ($this->discount_price && $this->discount_price > 0)
            ? $this->discount_price
            : $this->price;
    }

    public function getIsDiscountedAttribute()
    {
        return $this->discount_price && $this->discount_price > 0 && $this->discount_price < $this->price;
    }

    public function getThumbnailUrlAttribute()
    {
        if (!$this->thumbnail) {
            return asset('images/project-placeholder.jpg');
        }
        if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
            return $this->thumbnail;
        }
        return asset('storage/' . $this->thumbnail);
    }
}