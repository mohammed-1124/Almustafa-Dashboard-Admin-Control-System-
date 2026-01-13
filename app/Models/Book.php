<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Book extends Model
{
    //
    use HasFactory, Notifiable,HasUlids;
    
    protected $keyType = "string";

    public $incrementing = false;

    protected $fillable = ['title', 'author', 'category', 'description', 'cover_image', 'purchase_link', 'is_active'];
}
