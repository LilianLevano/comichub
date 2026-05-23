<?php

namespace App\View\Components\FormFields;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Comic;
use App\Models\Comment;
use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['name', 'email', 'password', 'bio', 'birthday', 'is_admin', 'image_path',];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function comics(){
        return $this->hasMany(Comic::class, 'user_id', 'id');   // 1:M
    }

    public function comments(){
        return $this->hasMany(Comment::class, 'user_id', 'id');     // 1:M
    }

    public function faqs(){
        return $this->hasMany(Faq::class, 'user_id', 'id');      // 1:M
    }

    public function likedComics()
    {
        return $this->belongsToMany(Comic::class, 'comic_user_likes');  // M:M
    }
}
