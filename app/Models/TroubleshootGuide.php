<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TroubleshootGuide extends Model
{
    use HasFactory;

    protected $primaryKey = 'guide_id';

    protected $fillable = [
        'vehicle_category',
        'title',
        'difficulty',
        'symptoms',
        'steps',
        'tools_needed',
        'video_url',
    ];
}
