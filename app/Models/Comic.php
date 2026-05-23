<?php

namespace App\Models;

use App\View\Components\FormFields\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comic extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'author', 'user_id', 'release_date', 'image_path', 'category_id', 'body'];

    public function category(){
        return $this->belongsTo(Category::class, 'category_id', 'id');  // M:1
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');  //M:1
    }

    public function comments() {
        return $this->hasMany(Comment::class, 'comic_id', 'id'); //1:M
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'comic_tag', 'comic_id', 'tag_id'); // M:M
    }

    public function likedByUsers()
    {
        return $this->belongsToMany(User::class, 'comic_user_likes');   //M:M
    }

    public function isLikedBy(User $user): bool
    {
        return $this->likedByUsers()->where('user_id', $user->id)->exists();
    }

}
