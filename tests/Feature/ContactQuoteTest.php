<?php

namespace Tests\Feature;

use App\Models\ContactSubmission;
use App\Models\PageContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class ContactQuoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_map_uses_contact_slug_and_validates_embed_output(): void
    {
        $page = PageContent::factory()->create([
            'page' => 'contact', 'is_active' => true,
            'content' => ['map' => ['name' => 'Our office location', 'address' => 'Test address', 'embed_url' => 'https://www.google.com/maps/embed?pb=test', 'directions_url' => 'https://maps.google.com/']],
        ]);
        $this->get('/contact')->assertOk()->assertSee('Our office location')->assertSee('Test address')
            ->assertSee('src="https://www.google.com/maps/embed?pb=test"', false);
        $page->update(['content' => ['map' => ['embed_url' => 'https://evil.example/embed', 'directions_url' => 'javascript:alert(1)']]]);
        $this->get('/contact')->assertOk()->assertDontSee('https://evil.example/embed')->assertDontSee('javascript:alert(1)');
    }

    public function test_quote_is_saved_with_every_detail_and_visible_in_dashboard(): void
    {
        $this->get('/contact')->assertOk()->assertViewIs('frontend.pages.contact')
            ->assertSee('name="_token"', false)->assertDontSee('event.preventDefault()', false)
            ->assertSee('<title>Contact GAGE | Request a Quote</title>', false);
        $this->post('/contact', [
            'enquiry_type' => 'quote', 'full_name' => 'Alex', 'email_address' => 'alex@example.com',
            'phone_number' => '+9601234567', 'company' => 'Island Resort', 'gage_company' => 'fire',
            'service' => 'fire', 'island' => 'Baa Atoll', 'contact_method' => 'email',
            'consent' => '1', 'message' => 'We need an inspection.',
        ])->assertSessionHasNoErrors()->assertRedirect('/contact/success');
        $this->get('/contact/success')->assertOk()->assertSee('your enquiry has been sent.')->assertSee('alex@example.com')->assertSee('GAGE Fire Safety');

        $submission = ContactSubmission::firstOrFail();
        $this->assertSame('Quote enquiry — GAGE Fire Safety', $submission->subject);
        foreach (['We need an inspection.', 'Island Resort', 'Fire safety', 'Baa Atoll', 'Preferred contact method: Email', 'Consent to contact and handling of details: Yes'] as $detail) {
            $this->assertStringContainsString($detail, $submission->message);
        }
        $this->withoutVite()->actingAs(User::factory()->cmsManager()->create())
            ->get('/backend/contact-submissions/'.$submission->id)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('submission.message', $submission->message)
                ->where('submission.subject', $submission->subject));
    }

    public function test_invalid_quote_repopulates_form_and_is_not_saved(): void
    {
        $this->from('/contact')->post('/contact', [
            'enquiry_type' => 'quote', 'full_name' => 'Alex', 'email_address' => 'invalid',
            'gage_company' => 'unknown', 'service' => 'unknown', 'contact_method' => 'unknown',
            'message' => 'Please help', 'company' => 'Island Resort',
        ])->assertRedirect('/contact')->assertSessionHasErrors(['email_address', 'phone_number', 'gage_company', 'service', 'contact_method', 'consent']);
        session()->reflash();
        session()->save();
        $this->get('/contact')->assertOk()->assertSee('Island Resort')->assertSee('Please help')
            ->assertSee('Please correct the following:');
        $this->assertDatabaseCount('contact_submissions', 0);
    }
}
