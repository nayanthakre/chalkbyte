<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisionMission extends Model
{
    use HasFactory;

    protected $table = 'vision_mission';

    protected $fillable = [
        'badge_title',
        'heading',
        'subheading',
        'vision_title',
        'vision_subtitle',
        'vision_description',
        'vision_image',
        'vision_points',
        'mission_title',
        'mission_subtitle',
        'mission_description',
        'mission_image',
        'mission_points',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'vision_points' => 'array',
        'mission_points' => 'array',
    ];

    public static function getActive(): ?self
    {
        return static::where('is_active', true)->first();
    }
}
