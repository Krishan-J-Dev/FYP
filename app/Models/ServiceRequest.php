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
        'mechanic_id',
        'tow_id',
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

    // Relationship to the Driver
    public function driver()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Relationship to the Master Provider User Account
    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id', 'user_id');
    }

    // Relationship to Mechanic Table (ER Diagram)
    public function mechanic()
    {
        return $this->belongsTo(Mechanic::class, 'mechanic_id', 'mechanic_id');
    }

    // Relationship to TowService Table (ER Diagram)
    public function towService()
    {
        return $this->belongsTo(TowService::class, 'tow_id', 'tow_id');
    }

    // Relationship to Review (One-to-One: One request gets one review)
    public function review()
    {
        return $this->hasOne(Review::class, 'request_id', 'request_id');
    }
}