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

    public function test_header_keeps_commitment_and_community_links_while_about_and_contact_stay_in_the_footer(): void
    {
        $response = $this->get(route('home'))->assertOk();

        preg_match('/<nav id="site-nav".*?<\/nav>/s', $response->getContent(), $headerNav);
        $nav = $headerNav[0] ?? '';

        $this->assertStringContainsString('Make a Commitment', $nav);
        $this->assertStringContainsString('Prayer Requests', $nav);
        $this->assertStringContainsString('Community Updates', $nav);
        $this->assertStringNotContainsString('>Mantras</a>', $nav);
        $this->assertStringNotContainsString('>About</a>', $nav);
        $this->assertStringNotContainsString('>Contact</a>', $nav);

        $response->assertSee(route('about'), false)
            ->assertSee(route('contact'), false);
    }
}
