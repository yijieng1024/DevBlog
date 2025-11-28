<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Post extends Model implements HasMedia // Implements Media Interface
{
    use HasFactory, HasSlug, InteractsWithMedia; // Uses the Traits

    protected $fillable = ['title', 'body', 'published_at', 'user_id', 'slug', 'is_public'];

    protected $casts = [
        'published_at' => 'datetime',
        'is_public' => 'boolean',
    ];

    // spatie/laravel-sluggable configuration
    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title') // Generate slug from the 'title' column
            ->saveSlugsTo('slug');       // Save it to the 'slug' column
    }

    //user relationship
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}