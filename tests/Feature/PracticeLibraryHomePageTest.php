<?php

namespace Tests\Feature;

use App\Models\CustomPractice;
use Tests\TestCase;

class PracticeLibraryHomePageTest extends TestCase
{
    public function test_homepage_flags_website_practices_and_lists_user_practices_by_transmission(): void
    {
        CustomPractice::factory()->create([
            'title' => 'Shared refuge practice',
            'requires_transmission' => false,
        ]);
        CustomPractice::factory()->requiresTransmission()->create([
            'title' => 'Shared guru yoga',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Sūtra of Boundless Life')
            ->assertSee('Supplied by this website')
            ->assertDontSee('Uṣṇīṣavijayā Dhāraṇī')
            ->assertDontSee('Sitātapatrā Dhāraṇī')
            ->assertSee('User-generated practices')
            ->assertSee('Shared refuge practice')
            ->assertSee('Shared guru yoga')
            ->assertSee('May require transmission');
    }
}
