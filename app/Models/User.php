<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['name', 'email', 'password', 'bio', 'birthday', 'is_admin', 'is_read_only', 'image_path'];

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
            'birthday' => 'datetime',
            'is_read_only' => 'boolean',
        ];
    }

    public function comics()
    {
        return $this->hasMany(Comic::class, 'user_id', 'id');   // 1:M
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'user_id', 'id');     // 1:M
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class, 'user_id', 'id');      // 1:M
    }

    public function likedComics()
    {
        return $this->belongsToMany(Comic::class, 'comic_user_likes');  // M:M
    }
}
