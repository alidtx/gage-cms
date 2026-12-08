<?php

namespace App\Notifications;

use App\Mail\AdminEnquiryMail;
use App\Models\ContactSubmission;
use App\Models\TrainingEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewEnquiry extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [60, 300];

    public function __construct(public ContactSubmission|TrainingEnquiry $enquiry) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /** @return array<string, string> */
    public function viaConnections(): array
    {
        return ['database' => 'sync', 'mail' => 'database'];
    }

    /** @return array{kind: string, enquiry_id: int, title: string, message: string} */
    public function toDatabase(object $notifiable): array
    {
        $contact = $this->enquiry instanceof ContactSubmission;

        return [
            'kind' => $contact ? 'contact' : 'training',
            'enquiry_id' => $this->enquiry->id,
            'title' => $contact ? 'New contact enquiry' : 'New training booking enquiry',
            'message' => $this->enquiry->full_name.' — '.($contact ? $this->enquiry->subject : $this->enquiry->programme_label),
        ];
    }

    public function toMail(object $notifiable): AdminEnquiryMail
    {
        return (new AdminEnquiryMail($this->enquiry, $notifiable->name))
            ->to(config('enquiries.admin_email') ?: $notifiable->email);
    }
}
