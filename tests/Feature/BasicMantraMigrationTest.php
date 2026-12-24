<?php

namespace Tests\Feature;

use App\Models\Mantra;
use App\Support\MantraCatalog;
use Tests\TestCase;

class BasicMantraMigrationTest extends TestCase
{
    public function test_migrate_loads_the_website_supplied_practices(): void
    {
        $this->assertDatabaseHas('mantras', [
            'slug' => 'sutra-boundless-life',
            'name' => 'Sūtra of Boundless Life',
            'transliteration' => 'oṃ namo bhagavate aparimitāyur-jñāna-suviniścita-tejo-rājāya tathāgatāya arhate samyak saṃbuddhāya | tadyathā | oṃ puṇye puṇye mahā-puṇye \'parimita-puṇye \'parimita-puṇya-jñāna-saṃbhāropacite | oṃ sarva-saṃskāra-pariśuddhe dharmate gagana-samudgate svabhāva-viśuddhe mahā-naya-parivāre svāhā',
            'section' => 'open',
            'is_website_supplied' => true,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('mantras', [
            'slug' => 'heart-sutra-mantra',
            'name' => 'Heart Sutra Mantra',
            'is_website_supplied' => true,
        ]);
        $this->assertDatabaseHas('mantras', [
            'slug' => 'om-mani-padme-hum',
            'name' => 'Avalokiteshvara mantra',
            'section' => 'transmission',
            'is_website_supplied' => true,
        ]);
        $this->assertDatabaseHas('mantras', [
            'slug' => 'other-custom-mantra',
            'is_custom_option' => true,
            'is_website_supplied' => true,
        ]);
        $this->assertSame(0, Mantra::query()->whereIn('slug', MantraCatalog::retiredSlugs())->where('is_active', true)->count());
        $this->assertDatabaseHas('mantras', [
            'slug' => 'dedicate-daily-practice',
            'category' => 'daily',
            'is_website_supplied' => true,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('mantras', [
            'slug' => 'tonglen',
            'category' => 'foundational',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('mantras', [
            'slug' => 'offering-lamps',
            'category' => 'offering',
            'is_active' => true,
        ]);
        $this->assertSame(20, Mantra::query()->where('is_website_supplied', true)->where('is_active', true)->count());

        $this->get(route('mantras.index'))
            ->assertOk()
            ->assertSee('Sūtra of Boundless Life')
            ->assertSee('Medicine Buddha Dhāraṇī')
            ->assertSee('Heart Sutra Mantra')
            ->assertSee('Avalokiteshvara mantra')
            ->assertDontSee('Uṣṇīṣavijayā Dhāraṇī')
            ->assertDontSee('Sitātapatrā Dhāraṇī');
    }
}
