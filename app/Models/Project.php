<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

use App\Traits\Translatable;

class Project extends Model
{
    use Translatable;

    protected $fillable = [
        'title',
        'title_en',
        'slug',
        'description',
        'description_en',
        'content',
        'content_en',
        'image',
        'project_link',
        'github_link',
        'technologies',
        'order',
        'github_repo_id',
        'github_repo_name',
        'is_private',
        'is_visible',
        'stars_count',
        'forks_count',
    ];

    protected $casts = [
        'technologies' => 'array',
        'is_private' => 'boolean',
        'is_visible' => 'boolean',
        'stars_count' => 'integer',
        'forks_count' => 'integer',
    ];

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class)->orderBy('order', 'asc');
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? Storage::url($this->image) : null;
    }
}
