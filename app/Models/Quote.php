<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Quote extends Model
{
    //
      use HasFactory, Notifiable,HasUuids;
    
    protected $keyType = "string";

    public $incrementing = false;
     

    protected $fillable = [
        'visitor_name', 
        'email', 
        'phone', 
        'text', 
        'is_approved', 
        'is_featured'
    ];
    protected $casts = [
        'is_approved' => 'boolean',
        'is_featured' => 'boolean',
    ];
}
