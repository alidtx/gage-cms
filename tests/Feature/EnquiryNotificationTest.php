<?php

namespace Tests\Feature;

use App\Mail\AdminEnquiryMail;
use App\Models\ContactSubmission;
use App\Models\ProgrammeGroup;
use App\Models\TrainingEnquiry;
use App\Models\User;
use App\Notifications\NewEnquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class EnquiryNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_submission_stores_admin_alert_and_queues_email_to_current_login_address(): void
    {
        $admin = User::factory()->cmsManager()->create(['email' => 'admin@example.com']);
        $other = User::factory()->create();
        config(['enquiries.admin_user_id' => $admin->id, 'enquiries.admin_email' => null, 'mail.default' => 'array']);

        $this->post(route('contact.store'), [
            'full_name' => 'Alex', 'email_address' => 'alex@example.com',
            'subject' => 'Security enquiry', 'message' => 'Please contact me.',
        ])->assertRedirect(route('contact.success'))->assertSessionHasNoErrors();

        $submission = ContactSubmission::sole();
        $notification = $admin->notifications()->sole();
        $this->assertSame('contact', $notification->data['kind']);
        $this->assertSame($submission->id, $notification->data['enquiry_id']);
        $this->assertSame(0, $other->notifications()->count());
        $this->assertDatabaseCount('jobs', 1);
        $this->assertCount(0, Mail::mailer('array')->getSymfonyTransport()->messages());

        $admin->update(['email' => 'updated@example.com']);
        $job = Queue::connection('database')->pop();
        $job->fire();
        $job->delete();
        $message = Mail::mailer('array')->getSymfonyTransport()->messages()->sole()->getOriginalMessage();
        $this->assertSame('updated@example.com', $message->getTo()[0]->getAddress());
        $this->assertStringContainsString('Security enquiry', $message->getHtmlBody());
        $this->assertStringContainsString('Security enquiry', $message->getTextBody());
        $this->assertStringContainsString(route('backend.contact-submissions.show', $submission), $message->getHtmlBody());

        $this->actingAs($admin)->withoutVite()->get(route('backend.notifications.index'))
            ->assertInertia(fn (Assert $page) => $page->where('notificationFeed.unreadCount', 1)->has('notifications.data', 1));
        $this->post(route('backend.notifications.open', $notification->id))
            ->assertRedirect(route('backend.contact-submissions.show', $submission));
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_training_booking_alert_opens_the_requested_enquiry_and_invalid_forms_do_not_notify(): void
    {
        $admin = User::factory()->cmsManager()->create();
        config(['enquiries.admin_user_id' => $admin->id]);
        $group = ProgrammeGroup::create(['name' => 'Core', 'slug' => 'core']);
        $division = $group->divisions()->create(['name' => 'Safety', 'slug' => 'safety', 'number' => 1, 'is_published' => true]);
        $program = $division->programmes()->create(['title' => 'First Aid', 'position' => 1, 'is_published' => true]);
        $data = ['programme_id' => $program->id, 'full_name' => 'Learner', 'organisation' => 'Resort',
            'email' => 'learner@example.com', 'phone' => '1234567', 'participants' => 5, 'delivery_preference' => 'on_site'];
        $this->post(route('frontend.programmes.enquire', $division), [...$data, 'email' => 'bad'])
            ->assertSessionHasErrors('email');
        $this->assertDatabaseCount('notifications', 0);
        $this->assertDatabaseCount('jobs', 0);
        $this->post(route('frontend.programmes.enquire', $division), $data)->assertSessionHasNoErrors();

        $enquiry = TrainingEnquiry::sole();
        $notification = $admin->notifications()->sole();
        $this->assertSame('training', $notification->data['kind']);
        $this->assertSame('Learner — First Aid', $notification->data['message']);
        $this->assertDatabaseCount('jobs', 1);
        $url = route('backend.training-enquiries.index', ['enquiry' => $enquiry->id]);
        $this->assertStringContainsString($url, (new NewEnquiry($enquiry))->toMail($admin)->render());
        $this->actingAs($admin)->post(route('backend.notifications.open', $notification->id))->assertRedirect($url);
        $this->withoutVite()->get($url)->assertInertia(fn (Assert $page) => $page->where('selectedEnquiry.id', $enquiry->id));
    }

    public function test_notification_access_and_mark_all_read_are_scoped_to_the_current_user(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->cmsManager()->create();
        $owner->notifyNow(new NewEnquiry(ContactSubmission::factory()->create()), ['database']);
        $other->notifyNow(new NewEnquiry(ContactSubmission::factory()->create()), ['database']);
        $notification = $owner->notifications()->sole();

        $this->get(route('backend.notifications.index'))->assertRedirect(route('login'));
        $this->post(route('backend.notifications.open', $notification->id))->assertRedirect(route('login'));
        $this->patch(route('backend.notifications.read-all'))->assertRedirect(route('login'));
        $this->actingAs($other)->post(route('backend.notifications.open', $notification->id))->assertNotFound();
        $this->withoutVite()->get(route('backend.notifications.index'))
            ->assertInertia(fn (Assert $page) => $page->has('notifications.data', 1)
                ->where('notifications.data.0.id', $other->notifications()->sole()->id));
        $this->patch(route('backend.notifications.read-all'))->assertRedirect();
        $this->assertSame(0, $other->unreadNotifications()->count());
        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_both_enquiry_types_use_the_configured_recipient(): void
    {
        config(['enquiries.admin_email' => 'alirimon5@gmail.com']);
        $admin = User::factory()->make(['email' => 'admin@example.com']);
        foreach ([ContactSubmission::factory()->make(), new TrainingEnquiry] as $enquiry) {
            $mail = (new NewEnquiry($enquiry))->toMail($admin);
            $this->assertTrue($mail->hasTo('alirimon5@gmail.com'));
            $this->assertFalse($mail->hasTo('admin@example.com'));
        }
    }

    public function test_custom_mailable_escapes_submitted_content(): void
    {
        $submission = ContactSubmission::factory()->create(['subject' => '<script>alert(1)</script>']);
        $admin = User::factory()->cmsManager()->create();
        $mail = (new NewEnquiry($submission))->toMail($admin);

        $this->assertInstanceOf(AdminEnquiryMail::class, $mail);
        $mail->assertSeeInHtml('<script>alert(1)</script>');
        $this->assertStringNotContainsString('<script>', $mail->render());
        $mail->assertSeeInText('View enquiry in CMS:');
    }

    public function test_missing_recipient_does_not_notify_arbitrary_registered_users(): void
    {
        User::factory()->create();
        config(['enquiries.admin_user_id' => null]);
        $this->post(route('contact.store'), ['full_name' => 'Alex', 'email_address' => 'alex@example.com',
            'subject' => 'Question', 'message' => 'Hello'])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('contact_submissions', 1);
        $this->assertDatabaseCount('notifications', 0);
        $this->assertDatabaseCount('jobs', 0);
    }
}
