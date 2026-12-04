<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $primaryKey = 'review_id';

    protected $fillable = [
        'request_id',
        'user_id',
        'provider_id',
        'rating',
        'comment',
    ];

    // Relationship to the ServiceRequest
    public function serviceRequest()
    {
        return $this->belongsTo(ServiceRequest::class, 'request_id', 'request_id');
    }

    // Relationship to the Driver who gave the review
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}