<?php

namespace App\Notifications;

use App\Models\ContactSubmission;
use App\Models\TrainingEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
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

    public function toMail(object $notifiable): MailMessage
    {
        $contact = $this->enquiry instanceof ContactSubmission;
        $data = $this->toDatabase($notifiable);
        $email = $contact ? $this->enquiry->email_address : $this->enquiry->email;
        $url = $contact
            ? route('backend.contact-submissions.show', $this->enquiry->id)
            : route('backend.training-enquiries.index', ['enquiry' => $this->enquiry->id]);

        return (new MailMessage)
            ->subject($data['title'].' | GAGE')
            ->greeting('Hello '.$notifiable->name.',')
            ->line($data['message'])
            ->line('Email: '.$email)
            ->line('Phone: '.(($contact ? $this->enquiry->phone_number : $this->enquiry->phone) ?: 'Not provided'))
            ->action('View enquiry in CMS', $url)
            ->line('Sign in to the CMS to review the full details.');
    }
}
