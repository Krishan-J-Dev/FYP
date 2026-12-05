<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TowService extends Model
{
    use HasFactory;

    protected $primaryKey = 'tow_id';

    protected $fillable = [
        'user_id',
        'company_name',
        'email',
        'contact_number',
        'location',
        'latitude',
        'longitude',
        'rating',
        'is_verified',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class, 'tow_id', 'tow_id');
    }
}