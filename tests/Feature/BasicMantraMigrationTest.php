<?php

namespace Tests\Feature;

use App\Models\Mantra;
use Tests\TestCase;

class BasicMantraMigrationTest extends TestCase
{
    public function test_migrate_loads_the_core_sutric_dharanis_and_transmission_mantras(): void
    {
        $this->assertDatabaseHas('mantras', [
            'slug' => 'usnisavijaya-dharani',
            'name' => 'Uṣṇīṣavijayā Dhāraṇī',
            'section' => 'open',
        ]);
        $this->assertDatabaseHas('mantras', [
            'slug' => 'heart-sutra-mantra',
            'name' => 'Heart Sutra Mantra',
        ]);
        $this->assertDatabaseHas('mantras', [
            'slug' => 'om-mani-padme-hum',
            'name' => 'Avalokiteshvara mantra',
            'section' => 'transmission',
        ]);
        $this->assertDatabaseHas('mantras', [
            'slug' => 'other-custom-mantra',
            'is_custom_option' => true,
        ]);
        $this->assertSame(15, Mantra::query()->count());

        $this->get(route('mantras.index'))
            ->assertOk()
            ->assertSee('Uṣṇīṣavijayā Dhāraṇī')
            ->assertSee('Great Compassion Dhāraṇī')
            ->assertSee('Aparimitāyus Dhāraṇī')
            ->assertSee('Medicine Buddha Dhāraṇī')
            ->assertSee('Heart Sutra Mantra')
            ->assertSee('Śūraṅgama Dhāraṇī')
            ->assertSee('Rebirth in the Pure Land Dhāraṇī')
            ->assertSee('Sitātapatrā Dhāraṇī')
            ->assertSee('Avalokiteshvara mantra');
    }
}
