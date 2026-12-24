<?php

namespace Tests\Feature;

use App\Models\Commitment;
use App\Models\PrayerRequest;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_homepage_shows_live_community_totals(): void
    {
        Commitment::factory()->create(['accumulated_count' => 250]);
        PrayerRequest::factory()->approved()->create(['title' => 'Peace for a family']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Dedicate the Merit')
            ->assertSee('250')
            ->assertSee('Peace for a family');
    }

    public function test_homepage_keeps_the_submit_prayer_request_button_without_the_view_button(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Submit a prayer request')
            ->assertDontSee('View prayer requests');
    }

    public function test_homepage_lists_prayer_requests_before_practices(): void
    {
        PrayerRequest::factory()->approved()->create(['title' => 'Peace for a family']);

        $response = $this->get(route('home'))->assertOk();
        $content = $response->getContent();

        $this->assertNotFalse($content);
        $this->assertLessThan(
            strpos($content, 'Offer your practice'),
            strpos($content, 'Prayer requests'),
        );
        $response->assertSeeInOrder([
            'Prayer requests',
            'Peace for a family',
            'Offer your practice',
            'Submit a commitment',
            'Practices',
        ]);
    }

    public function test_header_puts_prayer_requests_first_while_about_and_contact_stay_in_the_footer(): void
    {
        $response = $this->get(route('home'))->assertOk();

        preg_match('/<nav id="site-nav".*?<\/nav>/s', $response->getContent(), $headerNav);
        $nav = $headerNav[0] ?? '';

        $this->assertLessThan(
            strpos($nav, 'Practices'),
            strpos($nav, 'Prayer Requests'),
        );
        $this->assertStringContainsString('Prayer Requests', $nav);
        $this->assertStringContainsString('Practices', $nav);
        $this->assertStringContainsString('Community Updates', $nav);
        $this->assertStringNotContainsString('>Mantras</a>', $nav);
        $this->assertStringNotContainsString('>About</a>', $nav);
        $this->assertStringNotContainsString('>Contact</a>', $nav);

        $response->assertSee(route('about'), false)
            ->assertSee(route('contact'), false);
    }
}
