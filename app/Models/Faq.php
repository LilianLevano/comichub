<?php

namespace App\Models;

use App\View\Components\FormFields\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    /** @use HasFactory<\Database\Factories\FaqFactory> */
    use HasFactory;

    protected $fillable = [
        'question',
        'category_id',
        'user_id',
        'answer',
    ];

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');  // M:1
    }

    public function category(){
        return $this->belongsTo(Category::class, 'category_id', 'id');  // M:1
    }
}
