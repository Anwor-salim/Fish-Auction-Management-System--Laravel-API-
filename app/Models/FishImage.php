<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FishImage extends Model
{
    use HasFactory;

    protected $fillable = ['fish_post_id', 'image_url'];

    public function fishPost()
    {
        return $this->belongsTo(FishPost::class);
    }
}
