<?php

namespace Tests\Feature;

use App\Models\Entity;
use App\Models\GlobalSetting;
use App\Models\PageContent;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TopbarTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_home_contact_tab_overrides_only_the_supplied_global_fields(): void
    {
        GlobalSetting::create(['contact_email' => 'office@example.com', 'contact_phone' => '1234567']);
        $home = PageContent::factory()->create(['page' => 'home']);
        $this->actingAs(User::factory()->cmsManager()->create())
            ->get(route('backend.pages.edit', $home))
            ->assertInertia(fn (Assert $page) => $page->where('pageContent.has_topbar_contact', true));

        $this->put(route('backend.pages.update', $home), [
            'name' => 'Home', 'slug' => 'home', 'is_active' => true,
            'content' => ['contact' => ['email' => 'home@example.com', 'phone' => '']],
        ])->assertSessionHasNoErrors();

        $this->get('/')->assertOk()->assertSee('mailto:home@example.com')->assertSee('tel:1234567');
        $this->get('/about')->assertSee('mailto:office@example.com')->assertDontSee('home@example.com');
        $home->update(['content' => ['contact' => ['phone' => '7654321']]]);
        $this->get('/')->assertSee('mailto:office@example.com')->assertSee('tel:7654321');
    }

    public function test_global_settings_supply_the_default_contact_for_each_missing_field(): void
    {
        $this->actingAs(User::factory()->cmsManager()->create())
            ->get(route('backend.global-settings.index'))->assertOk();
        $settings = GlobalSetting::firstOrFail();
        $url = route('backend.global-settings.update', $settings);
        $this->put($url, ['contact_email' => 'invalid', 'contact_phone' => '   '])
            ->assertSessionHasErrors(['contact_email', 'contact_phone']);
        $this->post($url, ['_method' => 'put', 'contact_email' => 'office@example.com', 'contact_phone' => '+960 555 1212'])
            ->assertSessionHasNoErrors()->assertRedirect(route('backend.global-settings.index'));

        $this->get('/about')->assertOk()->assertSee('mailto:office@example.com')->assertSee('tel:+9605551212');
        $page = PageContent::factory()->create(['page' => 'gage_technology', 'content' => ['contact' => ['phone' => '1234567']]]);
        $this->get('/gage-technology')->assertSee('mailto:office@example.com')->assertSee('tel:1234567');
        $page->update(['content' => ['contact' => ['email' => 'tech@example.com']]]);
        $this->get('/gage-technology')->assertSee('mailto:tech@example.com')->assertSee('tel:+9605551212');
    }

    public function test_company_contacts_saved_in_the_cms_fall_back_independently(): void
    {
        $page = PageContent::factory()->create(['page' => 'gage_fire_safety']);
        $data = ['name' => 'GAGE Fire Safety', 'slug' => $page->page, 'is_active' => true];
        $url = route('backend.pages.update', $page);
        $this->actingAs(User::factory()->cmsManager()->create());
        $this->put($url, $data + ['content' => ['contact' => ['phone' => 'invalid']]])->assertSessionHasErrors('content.contact.phone');
        $this->put($url, $data + ['content' => ['contact' => ['email' => 'fire@example.com', 'phone' => '']]])->assertSessionHasNoErrors();
        $this->get('/gage-fire-safety')->assertOk()->assertSee('mailto:fire@example.com')->assertSee('tel:+9604009119');
        $this->get('/about')->assertOk()->assertDontSee('fire@example.com')->assertSee('mailto:info@gage.com.mv');

        $page->update(['content' => ['contact' => ['phone' => '+960 123 4567', 'email' => '  ']]]);
        $this->get('/gage-fire-safety')->assertSee('tel:+9601234567')->assertSee('mailto:info@gage.com.mv');
        $page->update(['is_active' => false]);
        $this->get('/gage-fire-safety')->assertDontSee('tel:+9601234567')->assertSee('tel:+9604009119');
    }

    public function test_service_overrides_only_the_supplied_company_contact(): void
    {
        PageContent::factory()->create(['page' => 'gage_security', 'content' => ['contact' => ['email' => 'security@example.com', 'phone' => '1234567']]]);
        $entity = Entity::factory()->create(['slug' => 'gage_security', 'is_active' => true]);
        $page = PageContent::factory()->create(['content' => ['contact' => ['phone' => '7654321']]]);
        $service = Service::factory()->create(['entity_id' => $entity->id, 'page_content_id' => $page->id]);
        $this->get($service->detailPath())->assertOk()->assertSee('mailto:security@example.com')->assertSee('tel:7654321');
        $page->update(['is_active' => false]);
        $this->get($service->detailPath())->assertOk()->assertSee('tel:1234567')->assertDontSee('tel:7654321');
    }

    public function test_page_override_keeps_the_other_training_contact(): void
    {
        PageContent::factory()->create(['page' => 'gage_training_instruction', 'content' => ['contact' => ['email' => 'training@example.com', 'phone' => '1234567']]]);
        $this->get('/training/programmes')->assertOk()->assertSee('mailto:training@example.com');
        $this->view('frontend.partials.header', ['companyTheme' => 'training', 'topbarEmail' => 'override@example.com', 'navigationSolutions' => []])
            ->assertSee('mailto:override@example.com')->assertSee('tel:1234567');
    }

    public function test_contact_links_use_the_supplied_email_and_formatted_phone_number(): void
    {
        $this->view('frontend.components.topbar', [
            'email' => 'team@example.com',
            'phone' => '+960 123-4567',
        ])->assertSee('href="mailto:team@example.com"', false)
            ->assertSeeText('team@example.com')
            ->assertSee('href="tel:+9601234567"', false)
            ->assertSeeText('+960 123-4567');
    }

    public function test_only_the_security_topbar_shows_the_forecast(): void
    {
        $data = [
            'email' => 'team@example.com',
            'phone' => '+960 1234567',
            'forecast' => [['label' => 'Today', 'condition' => 'Sunny', 'icon' => null, 'temperature' => 28]],
        ];
        Route::view('/test-security', 'frontend.components.topbar', $data)->name('frontend.gage-security');
        Route::view('/test-other', 'frontend.components.topbar', $data)->name('test.other');

        $this->get('/test-security')->assertOk()->assertSeeText('28°C');
        $this->get('/test-other')->assertOk()->assertDontSeeText('28°C');
    }
}
