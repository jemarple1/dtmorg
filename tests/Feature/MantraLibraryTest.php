<?php

namespace Tests\Feature;

use App\MantraSection;
use App\Models\CustomPractice;
use App\Models\CustomPracticeLike;
use App\Models\Mantra;
use Tests\TestCase;

class MantraLibraryTest extends TestCase
{
    public function test_mantra_library_lists_website_supplied_sutric_practices(): void
    {
        $this->get(route('dedicate.index'))
            ->assertOk()
            ->assertSee('Dedicate Your Practice')
            ->assertSee('Dedicate your daily practice')
            ->assertSee('Foundational practices')
            ->assertSee('Refuge')
            ->assertSee('Tonglen')
            ->assertSee('Offering practices')
            ->assertSee('Offering lamps')
            ->assertSee('Sang and incense')
            ->assertSee('Open to all: Core Sutric Dhāraṇīs')
            ->assertSee('Sūtra of Boundless Life')
            ->assertSee('Medicine Buddha Dhāraṇī')
            ->assertSee('Heart Sutra Mantra')
            ->assertSee('Supplied by this website')
            ->assertSee('Practices that may require transmission')
            ->assertSee('Avalokiteshvara mantra')
            ->assertSee('Vajrasattva six-syllable mantra')
            ->assertDontSee('Uṣṇīṣavijayā Dhāraṇī')
            ->assertDontSee('Great Compassion Dhāraṇī')
            ->assertDontSee('Aparimitāyus Dhāraṇī')
            ->assertDontSee('Śūraṅgama Dhāraṇī')
            ->assertDontSee('Rebirth in the Pure Land Dhāraṇī')
            ->assertDontSee('Sitātapatrā Dhāraṇī')
            ->assertDontSee('Vajrasattva hundred-syllable mantra')
            ->assertSee('non-sectarian and open to all within the Vajrayana tradition');
    }

    public function test_boundless_life_page_uses_the_lotsawa_house_mantra(): void
    {
        $mantra = Mantra::query()->where('slug', 'sutra-boundless-life')->firstOrFail();

        $this->get(route('mantras.show', $mantra))
            ->assertOk()
            ->assertSee('Sūtra of Boundless Life')
            ->assertSee('Supplied by this website')
            ->assertSee('oṃ namo bhagavate aparimitāyur-jñāna-suviniścita-tejo-rājāya')
            ->assertSee('https://www.lotsawahouse.org/words-of-the-buddha/sutra-boundless-life', false)
            ->assertDontSee('This practice may require empowerment, reading transmission, or instruction from a qualified teacher.');
    }

    public function test_user_generated_practices_are_ordered_by_likes_and_grouped_by_transmission(): void
    {
        $lessLiked = CustomPractice::factory()->create([
            'title' => 'Quiet evening refuge',
            'requires_transmission' => false,
        ]);
        $moreLiked = CustomPractice::factory()->create([
            'title' => 'Morning water offering',
            'requires_transmission' => false,
        ]);
        $transmissionPractice = CustomPractice::factory()->requiresTransmission()->create([
            'title' => 'Lineage guru yoga',
        ]);

        CustomPracticeLike::factory()->create([
            'custom_practice_id' => $moreLiked->id,
            'liker_key' => 'guest:one',
        ]);
        CustomPracticeLike::factory()->create([
            'custom_practice_id' => $moreLiked->id,
            'liker_key' => 'guest:two',
        ]);
        CustomPracticeLike::factory()->create([
            'custom_practice_id' => $lessLiked->id,
            'liker_key' => 'guest:three',
        ]);

        $response = $this->get(route('dedicate.index'))->assertOk();
        $content = $response->getContent();

        $this->assertNotFalse($content);
        $this->assertLessThan(
            strpos($content, 'Quiet evening refuge'),
            strpos($content, 'Morning water offering'),
        );
        $response->assertSeeInOrder([
            'User-generated practices open to all',
            'Morning water offering',
            'Quiet evening refuge',
            'User-generated practices that may require transmission',
            'Lineage guru yoga',
        ]);
        $this->assertTrue($transmissionPractice->requires_transmission);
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
            'name' => 'Vajrasattva six-syllable mantra',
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
