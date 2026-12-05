<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'title', 'property_image', 'description',
        'location', 'price', 'contact_number',
    ];

    public function user() { return $this->belongsTo(User::class); }
}
