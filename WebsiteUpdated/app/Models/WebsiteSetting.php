<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    use HasFactory;

    protected $table = 'website_settings';

    protected $fillable = [
        'site_name',
        'tagline',
        'logo',
        'favicon',
        'primary_color',
        'secondary_color',
        'email',
        'phone',
        'address',
        'map_iframe',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'instagram_url',
        'youtube_url',
        'footer_text',
        'meta_title',
        'meta_description',
    ];

    /**
     * Singleton helper to get active settings or default instance.
     */
    public static function getSettings(): self
    {
        return static::firstOrCreate([], [
            'site_name' => 'Chalkbyte',
            'tagline' => 'Learn Smarter. Build Your Future.',
            'primary_color' => '#1456A0',
            'secondary_color' => '#2475D5',
            'email' => 'info@chalkbyte.tech',
            'phone' => '+1 (800) 242-5529',
            'address' => '2nd floor morey sadan, opp. Bajaj KTM showroom, Nagpur, Maharashtra 440001',
            'map_iframe' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3168.639304193589!2d-122.08624618469227!3d37.42199997982521!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808fb7495bec0189%3A0x77c2299d6d37a85!2sMountain%20View%2C%20CA!5e0!3m2!1sen!2sus!4v1680000000000!5m2!1sen!2sus',
            'facebook_url' => 'https://facebook.com',
            'twitter_url' => 'https://twitter.com',
            'linkedin_url' => 'https://linkedin.com',
            'instagram_url' => 'https://instagram.com',
            'youtube_url' => 'https://youtube.com',
            'footer_text' => 'Empowering developers, designers, and students worldwide with cutting-edge learning workflows, practical industry projects, and verified credentials.',
            'meta_title' => 'Chalkbyte | Next-Gen Learning Management System',
            'meta_description' => 'Chalkbyte is a modern LMS built for students, educators, and enterprise teams. Learn smarter, track progress, and build your future.',
        ]);
    }
}

