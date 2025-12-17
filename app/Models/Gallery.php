<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'before_image',
        'after_image',
        'keterangan',
    ];

    /**
     * Get the URL for the before image.
     *
     * @return string
     */
    public function getBeforeImageUrlAttribute()
    {
        return asset('storage/' . $this->before_image);
    }

    /**
     * Get the URL for the after image.
     *
     * @return string
     */
    public function getAfterImageUrlAttribute()
    {
        return asset('storage/' . $this->after_image);
    }
}
