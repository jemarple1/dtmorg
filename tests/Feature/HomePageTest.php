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

    public function test_homepage_lists_prayer_requests_before_dedicate_your_practice(): void
    {
        PrayerRequest::factory()->approved()->create(['title' => 'Peace for a family']);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Prayer requests first. Then the practice you offer.')
            ->assertDontSee('Read the prayer requests. Submit the practice you are already doing.')
            ->assertSeeInOrder([
                'Prayer requests',
                'Submit a prayer request',
                'Peace for a family',
                'Dedicate Your Practice',
                'Dedicate your daily practice',
                'Foundational practices',
                'Offering practices',
                'Mantras and community practices',
            ]);
    }

    public function test_header_puts_prayer_requests_first_while_about_and_contact_stay_in_the_footer(): void
    {
        $response = $this->get(route('home'))->assertOk();

        preg_match('/<nav id="site-nav".*?<\/nav>/s', $response->getContent(), $headerNav);
        $nav = $headerNav[0] ?? '';

        $this->assertLessThan(
            strpos($nav, 'Dedicate Your Practice'),
            strpos($nav, 'Prayer Requests'),
        );
        $this->assertLessThan(
            strpos($nav, 'Community Updates'),
            strpos($nav, 'Dedicate Your Practice'),
        );
        $this->assertStringContainsString('Prayer Requests', $nav);
        $this->assertStringContainsString('Dedicate Your Practice', $nav);
        $this->assertStringContainsString('Community Updates', $nav);
        $this->assertStringNotContainsString('>Practices</a>', $nav);
        $this->assertStringNotContainsString('>User Practices</a>', $nav);
        $this->assertStringNotContainsString('>Mantras</a>', $nav);
        $this->assertStringNotContainsString('>About</a>', $nav);
        $this->assertStringNotContainsString('>Contact</a>', $nav);

        $response->assertSee(route('about'), false)
            ->assertSee(route('contact'), false);
    }
}
