<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class ContactMessage extends Model
{
    //
    // الحقول التي يسمح بتعبئتها جملة واحدة (Mass Assignment)
     use HasFactory, Notifiable,HasUuids;
    
    protected $keyType = "string";

    public $incrementing = false;
    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'is_read', // هذا الحقل نستخدمه لتمييز الرسائل الجديدة عن المقروءة
    ];

    /**
     * تحويل أنواع البيانات تلقائياً
     * هنا نخبر لارافيل أن يعامل is_read كقيمة منطقية (Boolean)
     */
    protected $casts = [
        'is_read' => 'boolean',
    ];
}
