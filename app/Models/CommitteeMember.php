<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class CommitteeMember extends Model
{
    use HasFactory, Notifiable,HasUuids;
    
    protected $keyType = "string";

    public $incrementing = false;

    // تحديد الحقول التي يسمح بتخزينها (Mass Assignment)
    protected $fillable = [
        'name',
        'position',
        'role',
        'image',
        'degree',
        'bio',
        'sort_order'
    ];

    /**
     * الحصول على رابط الصورة كاملاً
     * يساعدك هذا في عرض الصورة في الـ Blade بسهولة
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        // صورة افتراضية في حال عدم وجود صورة
        return asset('assets/default-avatar.png');
    }
}
