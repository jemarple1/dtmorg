<?php

namespace Tests\Feature;

use Tests\TestCase;

class AnalyticsTagTest extends TestCase
{
    public function test_public_pages_include_the_google_tag_manager_snippet(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('https://www.googletagmanager.com/gtm.js?id=GTM-K37NZWPR', false)
            ->assertSee('window.dataLayer = window.dataLayer || [];', false)
            ->assertSee('gtag(\'js\', new Date());', false);
    }
}
