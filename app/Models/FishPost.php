<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FishPost extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'name',
    'type',        // ← أضف هذا
    'weight',      // إذا أردت دعم الوزن
    'title',
    'description',
    'price',
    'quantity',
    'status'
];



    // العلاقة مع المستخدم (الصياد)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
