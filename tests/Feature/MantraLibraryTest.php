<?php

namespace Tests\Feature;

use App\MantraSection;
use App\Models\Mantra;
use Database\Seeders\MantraSeeder;
use Tests\TestCase;

class MantraLibraryTest extends TestCase
{
    public function test_mantra_library_lists_core_sutric_dharanis_as_open_to_all(): void
    {
        $this->seed(MantraSeeder::class);

        $this->get(route('mantras.index'))
            ->assertOk()
            ->assertSee('Open to all: Core Sutric Dhāraṇīs')
            ->assertSee('Uṣṇīṣavijayā Dhāraṇī')
            ->assertSee('Great Compassion Dhāraṇī')
            ->assertSee('Aparimitāyus Dhāraṇī')
            ->assertSee('Medicine Buddha Dhāraṇī')
            ->assertSee('Heart Sutra Mantra')
            ->assertSee('Śūraṅgama Dhāraṇī')
            ->assertSee('Rebirth in the Pure Land Dhāraṇī')
            ->assertSee('Sitātapatrā Dhāraṇī')
            ->assertSee('Practices that may require transmission')
            ->assertSee('Avalokiteshvara mantra')
            ->assertSee('non-sectarian and open to all within the Vajrayana tradition');
    }

    public function test_open_dharani_page_does_not_require_transmission(): void
    {
        $mantra = Mantra::factory()->create([
            'name' => 'Heart Sutra Mantra',
            'section' => MantraSection::Open,
            'source_sutra' => 'Prajñāpāramitāhṛdaya Sūtra',
        ]);

        $this->get(route('mantras.show', $mantra))
            ->assertOk()
            ->assertSee('Prajñāpāramitāhṛdaya Sūtra')
            ->assertDontSee('This practice may require empowerment, reading transmission, or instruction from a qualified teacher.');
    }

    public function test_transmission_mantra_page_notes_that_instruction_may_be_required(): void
    {
        $mantra = Mantra::factory()->create([
            'name' => 'Vajrasattva hundred-syllable mantra',
            'section' => MantraSection::Transmission,
        ]);

        $this->get(route('mantras.show', $mantra))
            ->assertOk()
            ->assertSee('This practice may require empowerment, reading transmission, or instruction from a qualified teacher.');
    }

    public function test_transmission_mantra_page_offers_a_youtube_video_when_one_is_available(): void
    {
        $mantra = Mantra::factory()->create([
            'name' => 'Avalokiteshvara mantra',
            'section' => MantraSection::Transmission,
            'youtube_url' => 'https://www.youtube.com/watch?v=TOpDQR4qd8s',
        ]);

        $this->get(route('mantras.show', $mantra))
            ->assertOk()
            ->assertSee('https://www.youtube-nocookie.com/embed/TOpDQR4qd8s', false)
            ->assertSee('Watch on YouTube');
    }
}
