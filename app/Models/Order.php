<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'fish_post_id', 'buyer_id', 'quantity', 'total_price', 'status'
    ];

    public function fishPost()
    {
        return $this->belongsTo(FishPost::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
}
