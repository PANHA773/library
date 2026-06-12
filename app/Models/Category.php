<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'icon'];

    public function translations()
    {
        return $this->hasMany(CategoryTranslation::class);
    }

    public function getTranslation($locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        return $this->translations()->where('locale', $locale)->first() 
            ?? $this->translations()->where('locale', 'en')->first();
    }

    public function getNameAttribute()
    {
        $translation = $this->getTranslation();
        return $translation?->name ?? $this->attributes['name'] ?? 'Uncategorized';
    }
}
