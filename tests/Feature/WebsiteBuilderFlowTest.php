<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WebsiteBuilderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_research_detects_blocked_social_site_conflicts_and_multiple_businesses(): void
    {
        config([
            'services.web_search.serper_api_key' => 'test-serper-key',
        ]);

        Http::fake([
            'https://instagram.com*' => Http::response('Login required', 403),
            'https://example-bakery.com*' => Http::response(
                '<html><head><title>Example Bakery</title></head><body>Call us at +91 98200 99999</body></html>',
                200
            ),
            'https://google.serper.dev/search' => Http::response([
                'places' => [
                    ['title' => 'Sharma Sweets - Dadar', 'address' => 'Dadar West, Mumbai', 'phoneNumber' => '022-24110000'],
                    ['title' => 'Sharma Sweets - Andheri', 'address' => 'Andheri East, Mumbai', 'phoneNumber' => '022-26830000'],
                ],
                'organic' => [
                    ['title' => 'Sharma Sweets', 'snippet' => 'Sweets in Mumbai', 'link' => 'https://example-bakery.com'],
                ],
            ], 200),
        ]);

        $business = Business::create([
            'name' => 'Sharma Sweets',
            'city' => 'Mumbai',
            'category' => 'Sweet Shop',
            'phone' => '+91 98200 11111',
            'instagram_url' => 'https://instagram.com/sharmasweets',
            'website_url' => 'https://example-bakery.com',
        ]);

        $this->post(route('businesses.research', $business))
            ->assertRedirect(route('businesses.show', $business));

        $business->refresh();
        $summary = $business->research_summary;

        $this->assertSame('needs_clarification', $business->research_status);
        $this->assertCount(2, $summary['disambiguation_candidates']);
        $this->assertNotEmpty($summary['conflicts']);

        $instagramSource = collect($summary['sources'])->firstWhere('label', 'Instagram');
        $this->assertSame('blocked', $instagramSource['status']);

        $this->post(route('businesses.resolve', $business), [
            'selected_candidate' => '0',
            'resolved' => ['phone' => '+91 98200 11111'],
        ])->assertRedirect(route('businesses.show', $business));

        $business->refresh();
        $this->assertSame('researched', $business->research_status);
        $this->assertSame('+91 98200 11111', $business->phone);
        $this->assertSame('Dadar West, Mumbai', $business->address);
    }

    public function test_demo_mode_generation_editing_regeneration_and_publishing_flow(): void
    {
        config([
            'services.ai.gemini.api_key' => null,
            'services.ai.openai.api_key' => null,
        ]);

        $business = Business::create([
            'name' => 'Kadam Dental Clinic',
            'city' => 'Pune',
            'category' => 'Dental Clinic',
            'description' => 'Family dental care and teeth whitening.',
            'phone' => '+91 98220 55555',
            'address' => 'FC Road, Pune',
            'owner_notes' => "Dental Checkup - Rs 500\nTeeth Cleaning - Rs 1200",
            'research_status' => 'local_only',
        ]);

        $this->post(route('businesses.generate', $business))
            ->assertRedirect();

        $website = Website::firstOrFail();
        $this->assertSame('demo', $website->generation_mode);
        $this->assertSame('kadam-dental-clinic-pune', $website->slug);
        $this->assertFalse($website->isPublished());

        // Unpublished draft must not be publicly accessible
        $this->get(route('sites.public', $website->slug))->assertStatus(404);

        // Pricing section must contain verified extracted prices from owner notes
        $pricing = $website->sections()->where('section_key', 'pricing')->firstOrFail();
        $this->assertTrue($pricing->is_visible);
        $this->assertSame('Rs 500', $pricing->content['items'][0]['price']);

        // Edit the About section manually
        $about = $website->sections()->where('section_key', 'about')->firstOrFail();
        $this->put(route('websites.sections.update', [$website, $about]), [
            'title' => 'About Dr. Kadam',
            'is_visible' => '1',
            'content' => [
                'heading' => 'Trusted Dental Care Since 2018',
                'body' => 'Custom edited clinic story.',
            ],
        ])->assertRedirect(route('websites.show', $website));

        $about->refresh();
        $this->assertTrue($about->is_user_edited);
        $this->assertSame('Trusted Dental Care Since 2018', $about->content['heading']);

        // Full regenerate with overwrite_edited=false preserves the edited section
        $this->post(route('websites.regenerate', $website), [
            'overwrite_edited' => '0',
        ])->assertRedirect(route('websites.show', $website));

        $about->refresh();
        $this->assertSame('Trusted Dental Care Since 2018', $about->content['heading']);

        // Single-section regenerate updates just that section
        $hero = $website->sections()->where('section_key', 'hero')->firstOrFail();
        $this->post(route('websites.sections.regenerate', [$website, $hero]), [
            'instruction' => 'Keep headline crisp',
        ])->assertRedirect(route('websites.show', $website));

        // Publish website -> accessible at public URL and reflected in dashboard counts
        $this->post(route('websites.publish', $website))
            ->assertRedirect(route('websites.show', $website));

        $this->get(route('sites.public', $website->slug))
            ->assertStatus(200)
            ->assertSee('Kadam Dental Clinic')
            ->assertSee('Trusted Dental Care Since 2018')
            ->assertSee('+91 98220 55555');

        $this->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Kadam Dental Clinic');
    }

    public function test_live_gemini_provider_generation_works_when_api_key_is_set(): void
    {
        config([
            'services.ai.provider' => 'gemini',
            'services.ai.gemini.api_key' => 'fake-gemini-key',
            'services.ai.gemini.model' => 'gemini-2.5-flash',
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'site_title' => 'Green Leaf Cafe',
                                'tagline' => 'Specialty Coffee in Bengaluru',
                                'theme_config' => ['primary_color' => '#14532d', 'accent_color' => '#16a34a'],
                                'sections' => [
                                    [
                                        'section_key' => 'hero',
                                        'title' => 'Hero',
                                        'is_visible' => true,
                                        'content' => [
                                            'badge' => 'Cafe • Bengaluru',
                                            'heading' => 'Green Leaf Cafe',
                                            'subheading' => 'Single-origin coffee roasted fresh.',
                                            'cta_text' => 'Visit Us',
                                        ],
                                    ],
                                    [
                                        'section_key' => 'contact',
                                        'title' => 'Contact',
                                        'is_visible' => true,
                                        'content' => [
                                            'heading' => 'Visit Green Leaf Cafe',
                                            'note' => 'Call ahead for group bookings.',
                                            'phone' => '+91 99999 00000', // should be overridden by verified business phone
                                        ],
                                    ],
                                ],
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $business = Business::create([
            'name' => 'Green Leaf Cafe',
            'city' => 'Bengaluru',
            'category' => 'Cafe',
            'description' => 'Single-origin coffee roasted fresh.',
            'phone' => '+91 80123 45678',
            'research_status' => 'local_only',
        ]);

        $this->post(route('businesses.generate', $business))->assertRedirect();

        $website = Website::firstOrFail();
        $this->assertSame('ai', $website->generation_mode);

        $contact = $website->sections()->where('section_key', 'contact')->firstOrFail();
        $this->assertSame('+91 80123 45678', $contact->content['phone']);
    }

    public function test_unique_slug_increments_for_duplicate_business_name_and_city(): void
    {
        $slug1 = Website::generateUniqueSlug('Rahul Bakery', 'Mumbai');
        $b1 = Business::create(['name' => 'Rahul Bakery', 'city' => 'Mumbai', 'category' => 'Bakery']);
        Website::create([
            'business_id' => $b1->id,
            'title' => 'Rahul Bakery',
            'slug' => $slug1,
            'status' => 'draft',
            'generation_mode' => 'demo',
        ]);

        $slug2 = Website::generateUniqueSlug('Rahul Bakery', 'Mumbai');
        $this->assertSame('rahul-bakery-mumbai', $slug1);
        $this->assertSame('rahul-bakery-mumbai-2', $slug2);
    }
}