<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class about extends Model
{
    protected $table = 'about_us';

     protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'story',
        'mission',
        'vision',
        'leadership',
        'global_title',
        'global_description',
        'global_link',
    ];

    protected $casts = [
        'leadership' => 'array',
    ];
}
