<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'abstract', 'content', 'author_name', 'author_avatar',
        'published_at', 'image_url', 'tags', 'is_featured'
    ];

    protected $casts = [
        'tags' => 'array',
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
    ];

    public function translations()
    {
        return $this->hasMany(PostTranslation::class);
    }

    public function getTranslation($locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        return $this->translations()->where('locale', $locale)->first() 
            ?? $this->translations()->where('locale', 'en')->first();
    }

    public function getTitleAttribute()
    {
        $translation = $this->getTranslation();
        return $translation?->title ?? $this->attributes['title'] ?? '';
    }

    public function getAbstractAttribute()
    {
        $translation = $this->getTranslation();
        return $translation?->abstract ?? $this->attributes['abstract'] ?? '';
    }

    public function getContentAttribute()
    {
        $translation = $this->getTranslation();
        return $translation?->content ?? $this->attributes['content'] ?? '';
    }

    public function getAuthorNameAttribute()
    {
        $translation = $this->getTranslation();
        return $translation?->author_name ?? $this->attributes['author_name'] ?? '';
    }
}
