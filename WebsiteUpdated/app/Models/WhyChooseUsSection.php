<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhyChooseUsSection extends Model
{
    use HasFactory;

    protected $table = 'why_choose_us_sections';

    protected $fillable = [
        'badge_title',
        'heading',
        'description',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
