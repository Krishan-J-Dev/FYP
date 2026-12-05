<?php

namespace App\Mail;

use App\Models\ServiceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ServiceRequestAssignedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $serviceRequest;

    public function __construct(ServiceRequest $serviceRequest)
    {
        $this->serviceRequest = $serviceRequest;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🚨 New Breakdown Job Assigned - Request #' . $this->serviceRequest->request_id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.service_request_assigned',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}