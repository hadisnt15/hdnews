<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class News extends Model
{
    use HasFactory;
    protected $fillable = ['news_title','news_slug','news_author_id','news_image','news_date','news_content'];

    protected $with = ['author','category'];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'news_author_id','id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'news_category_id', 'id');
    }

    public function scopeFilter(Builder $query, array $filters)
    {
        // cara1 jika hanya pencarian berdasarkan 1 kondisi
        // if ($filters['search'] ?? false) {
        //     $query->where('news_title', 'like', '%' . request('search') . '%');
        // }
        // // cara2 jika pencarian berdasarkan >1 kondisi
        // $query->when($filters['search'] ?? false, function($query, $search) {
        //     $query->where('news_title', 'like', '%' . request('search') . '%');
        // }); 
        // cara3 jika pencarian berdasarkan >1 kondisi+arrow function
        $query->when(
            $filters['search'] ?? false, 
            fn ($query, $search) =>
            $query->where('news_title', 'like', '%' . $search . '%')
        ); 
        $query->when(
            $filters['category'] ?? false,
            fn ($query, $category) =>
            $query->whereHas('category', fn($query) => $query->where('category_slug', $category))
        );
        $query->when(
            $filters['author'] ?? false,
            fn ($query, $author) =>
            $query->whereHas('author', fn($query) => $query->where('username', $author))
        );
    }
}
