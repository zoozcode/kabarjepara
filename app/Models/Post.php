<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    protected $with = ['kategori', 'author'];

    public function scopeFilter($query, array $filters){

        $query->when($filters['search'] ?? false, function($query, $search){
            return $query->where('title', 'like', '%' . $search . '%')
                ->orwhere('body', 'like', '%' . $search . '%');
        });

        $query->when($filters['kategori'] ?? false, function($query, $kategori){
            return $query->whereHas('kategori', function($query) use ($kategori){
                $query->where('slug', $kategori);
            });
        });

        $query->when($filters['author'] ?? false, fn($query, $author)=>
            $query->whereHas('author', fn($query) =>
                $query->where('name', $author)
            )
    );
    }

     public function kategori(){
        return $this->belongsTo(Kategori::class);
    }
    
    public function author(){
        return $this->belongsTo(User::class, 'user_id');
    }


    public function getRouteKeyName()
    {
        return 'slug';
    }
}
