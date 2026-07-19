<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Category;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'author',
        'isbn',
        'publisher',
        'pages',
        'publication_year',
        'price',
        'cost',
        'stock',
        'discount_percent',
        'image',
        'long_description',
        'category_id',
        'views',
        'rating',
        'featured',
        'active',
    ];

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
