<?php

namespace App\Mail;

use App\Models\ContactSubmission;
use App\Models\TrainingEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminEnquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ContactSubmission|TrainingEnquiry $enquiry,
        public string $adminName,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->heading().' | GAGE');
    }

    public function content(): Content
    {
        $contact = $this->enquiry instanceof ContactSubmission;

        return new Content(
            view: 'mail.admin-enquiry',
            text: 'mail.admin-enquiry-text',
            with: [
                'heading' => $this->heading(),
                'summary' => $contact ? $this->enquiry->subject : $this->enquiry->programme_label,
                'email' => $contact ? $this->enquiry->email_address : $this->enquiry->email,
                'phone' => ($contact ? $this->enquiry->phone_number : $this->enquiry->phone) ?: 'Not provided',
                'enquiryUrl' => $contact
                    ? route('backend.contact-submissions.show', $this->enquiry->id)
                    : route('backend.training-enquiries.index', ['enquiry' => $this->enquiry->id]),
            ],
        );
    }

    private function heading(): string
    {
        return $this->enquiry instanceof ContactSubmission
            ? 'New contact enquiry'
            : 'New training booking enquiry';
    }
}
