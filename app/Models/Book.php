<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'title', 'author_name', 'author_title', 'author_image',
        'description', 'abstract', 'publication_year', 'isbn', 'language',
        'pages', 'publisher', 'format', 'rating', 'image_url', 'cover_type', 'tags',
        'pdf_url', 'pdf_path'
    ];

    protected $casts = [
        'tags' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function translations()
    {
        return $this->hasMany(BookTranslation::class);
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

    public function getAuthorNameAttribute()
    {
        $translation = $this->getTranslation();
        return $translation?->author_name ?? $this->attributes['author_name'] ?? '';
    }

    public function getAuthorTitleAttribute()
    {
        $translation = $this->getTranslation();
        return $translation?->author_title ?? $this->attributes['author_title'] ?? '';
    }

    public function getDescriptionAttribute()
    {
        $translation = $this->getTranslation();
        return $translation?->description ?? $this->attributes['description'] ?? '';
    }

    public function getAbstractAttribute()
    {
        $translation = $this->getTranslation();
        return $translation?->abstract ?? $this->attributes['abstract'] ?? '';
    }
}
