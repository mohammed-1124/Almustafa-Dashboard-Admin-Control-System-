<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Article extends Model
{
    //
     use HasFactory, Notifiable,HasUuids;
    
    protected $keyType = "string";

    public $incrementing = false;
    protected $fillable = ['title', 'content', 'image', 'user_id'];

    // علاقة المقال بالكاتب (المستخدم الذي أنشأه)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
