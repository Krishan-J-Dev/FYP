<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $primaryKey = 'request_id';

    protected $fillable = [
        'user_id',
        'provider_id',
        'vehicle_type',
        'vehicle_brand_model',
        'service_type',
        'issue_type',
        'issue_description',
        'latitude',
        'longitude',
        'location_address',
        'status',
    ];

    // Relationship: Request belongs to a Driver
    public function driver()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Relationship: Request belongs to an assigned Provider
    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id', 'user_id');
    }
}