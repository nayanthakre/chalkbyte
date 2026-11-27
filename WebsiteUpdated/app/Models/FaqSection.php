<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaqSection extends Model
{
    use HasFactory;

    protected $table = 'faq_sections';

    protected $fillable = [
        'badge_title',
        'heading',
        'subheading',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
