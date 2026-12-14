<?php

namespace App\Models;

use App\Traits\BelongsToBranch;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use BelongsToBranch;
    protected $fillable = [
        'category_name',
        'category_code',
        'parent_id',
        'description',
        'image_url',
        'image_public_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Parent Category
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Sub Categories
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
}

