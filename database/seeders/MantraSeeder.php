<?php

namespace Database\Seeders;

use App\MantraSection;
use App\Models\Mantra;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MantraSeeder extends Seeder
{
    public function run(): void
    {
        $mantras = [
            [
                'name' => 'Uṣṇīṣavijayā Dhāraṇī',
                'slug' => 'usnisavijaya-dharani',
                'transliteration' => null,
                'description' => 'Tsugtor Namgyalma. A sutric dhāraṇī for purification and longevity: it is recited to cleanse negative karma, prevent rebirth in lower realms, and extend lifespan.',
                'tradition_notes' => 'Found in both East Asian liturgies and the Tibetan Kangyur. Simple sutra recitation is open to all. You may use the text you practice regularly.',
                'source_sutra' => 'Uṣṇīṣavijayā Dhāraṇī Sūtra',
                'reference_url' => 'https://en.wikipedia.org/wiki/U%E1%B9%A3%E1%B9%87%C4%AB%E1%B9%A3a_Vijaya_Dh%C4%81ra%E1%B9%87%C4%AB',
                'section' => MantraSection::Open,
                'sort_order' => 1,
            ],
            [
                'name' => 'Great Compassion Dhāraṇī',
                'slug' => 'great-compassion-dharani',
                'transliteration' => null,
                'description' => 'Nīlakaṇṭha / Da Bei Zhou. Associated with Avalokiteśvara; chanted daily in East Asian Mahāyāna temples for healing, blessing water, and clearing obstacles.',
                'tradition_notes' => 'A sutric dhāraṇī of compassion and protection. Simple recitation is open to all. You may use the text you practice regularly.',
                'source_sutra' => 'Nīlakaṇṭhaka Sūtra',
                'reference_url' => 'https://en.wikipedia.org/wiki/N%C4%ABlaka%E1%B9%87%E1%B9%ADha_Dh%C4%81ra%E1%B9%87%C4%AB',
                'section' => MantraSection::Open,
                'sort_order' => 2,
            ],
            [
                'name' => 'Aparimitāyus Dhāraṇī',
                'slug' => 'aparimitayus-dharani',
                'transliteration' => null,
                'description' => 'Tsepakme Zung. Taught by Shakyamuni Buddha to increase lifespan, merit, and wisdom. Widely recited by laypeople and monastics in Tibetan Buddhism.',
                'tradition_notes' => 'A sutric dhāraṇī of long life. Simple recitation is open to all. You may use the text you practice regularly.',
                'source_sutra' => 'Aparimitāyurjñāna Sūtra',
                'section' => MantraSection::Open,
                'sort_order' => 3,
            ],
            [
                'name' => 'Medicine Buddha Dhāraṇī',
                'slug' => 'medicine-buddha-mantra',
                'transliteration' => 'Tadyathā oṃ bhaiṣajye bhaiṣajye mahābhaiṣajye samudgate svāhā',
                'description' => 'Bhaiṣajyaguru. Pacifies physical and mental illness and relieves suffering; standard in both East Asian and Tibetan daily practices.',
                'tradition_notes' => 'This dharani is drawn from the sutras and is open to all. Recite it for the benefit of those who are ill, without claiming medical outcomes. You may use the text you practice regularly.',
                'source_sutra' => 'Bhaiṣajyaguruvaidūryaprabharāja Sūtra',
                'section' => MantraSection::Open,
                'sort_order' => 4,
            ],
            [
                'name' => 'Heart Sutra Mantra',
                'slug' => 'heart-sutra-mantra',
                'transliteration' => 'Gate gate pāragate pārasaṃgate bodhi svāhā',
                'description' => 'Prajñāpāramitā Dhāraṇī. Gate gate pāragate pārasaṃgate bodhi svāhā—summarizes the perfection of wisdom and emptiness; chanted universally across Mahāyāna schools.',
                'tradition_notes' => 'This mantra is found in the sutra and is open to all. You may use the text you practice regularly.',
                'source_sutra' => 'Prajñāpāramitāhṛdaya Sūtra',
                'section' => MantraSection::Open,
                'sort_order' => 5,
            ],
            [
                'name' => 'Śūraṅgama Dhāraṇī',
                'slug' => 'shurangama-dharani',
                'transliteration' => null,
                'description' => 'Leng Yan Zhou. A lengthy, foundational protective dhāraṇī chanted every morning in Chinese and Vietnamese Zen and Pure Land monasteries.',
                'tradition_notes' => 'A sutric dhāraṇī of protection and samādhi. Simple recitation is open to all. You may use the text you practice regularly.',
                'source_sutra' => 'Śūraṅgama Sūtra',
                'reference_url' => 'https://www.1buddhism.org/shurangama-dharani1',
                'section' => MantraSection::Open,
                'sort_order' => 6,
            ],
            [
                'name' => 'Rebirth in the Pure Land Dhāraṇī',
                'slug' => 'pure-land-rebirth-dharani',
                'transliteration' => null,
                'description' => 'Wang Sheng Zhou. Associated with Amitābha Buddha; recited to purify karma and ensure rebirth in Sukhāvatī.',
                'tradition_notes' => 'A sutric dhāraṇī of auspicious rebirth. Simple recitation is open to all. You may use the text you practice regularly.',
                'source_sutra' => 'Sukhāvatīvyūha / Pure Land texts',
                'reference_url' => 'https://en.wikipedia.org/wiki/Amitabha_Pure_Land_Rebirth_Dharani',
                'section' => MantraSection::Open,
                'sort_order' => 7,
            ],
            [
                'name' => 'Sitātapatrā Dhāraṇī',
                'slug' => 'sitatapatra-dharani',
                'transliteration' => null,
                'description' => 'Short sutric form. Invokes the White Parasol goddess to dispel interference, disputes, and natural calamities.',
                'tradition_notes' => 'Complex ritual sadhanas of Sitātapatrā require tantric transmission, while simple sutra recitation is open. You may use the text you practice regularly.',
                'source_sutra' => 'Sitātapatrā Sūtra',
                'section' => MantraSection::Open,
                'sort_order' => 8,
            ],
            [
                'name' => 'Avalokiteshvara mantra',
                'slug' => 'om-mani-padme-hum',
                'transliteration' => 'Oṃ maṇi padme hūṃ',
                'description' => 'The six-syllable mantra of Avalokiteshvara, associated with compassion for all beings.',
                'tradition_notes' => 'Widely practiced across Buddhist traditions. This mantra may require transmission or instruction from a qualified teacher. Please follow the guidance of your lineage.',
                'youtube_url' => 'https://www.youtube.com/watch?v=TOpDQR4qd8s',
                'section' => MantraSection::Transmission,
                'sort_order' => 20,
            ],
            [
                'name' => 'Vajrasattva six-syllable mantra',
                'slug' => 'vajrasattva-six-syllable-mantra',
                'transliteration' => 'Oṃ vajrasattva hūṃ',
                'description' => 'The short mantra of Vajrasattva, associated with purification.',
                'tradition_notes' => 'This is the basic six-syllable form. The longer hundred-syllable mantra is listed separately. This practice may require transmission from a qualified teacher.',
                'youtube_url' => 'https://www.youtube.com/watch?v=x08FBnIUeo0',
                'section' => MantraSection::Transmission,
                'sort_order' => 21,
            ],
            [
                'name' => 'Green Tara mantra',
                'slug' => 'green-tara-mantra',
                'transliteration' => 'Oṃ tāre tuttāre ture svāhā',
                'description' => 'The mantra of Green Tara, invoked for protection, swift assistance, and enlightened activity.',
                'tradition_notes' => 'Practiced in many Buddhist lineages as a mantra of compassionate activity. This practice may require transmission from a qualified teacher.',
                'youtube_url' => 'https://www.youtube.com/watch?v=fNrP1BwY9kc',
                'section' => MantraSection::Transmission,
                'sort_order' => 22,
            ],
            [
                'name' => 'Guru Rinpoche mantra',
                'slug' => 'guru-rinpoche-mantra',
                'transliteration' => 'Oṃ āḥ hūṃ vajra guru padma siddhi hūṃ',
                'description' => 'The twelve-syllable mantra of Padmasambhava, Guru Rinpoche.',
                'tradition_notes' => 'Especially associated with Nyingma and broader Vajrayana practice. This practice may require transmission from a qualified teacher.',
                'youtube_url' => 'https://www.youtube.com/watch?v=RZemYPhSgrk',
                'section' => MantraSection::Transmission,
                'sort_order' => 23,
            ],
            [
                'name' => 'Amitabha mantra',
                'slug' => 'amitabha-mantra',
                'transliteration' => 'Oṃ amideva hrīḥ',
                'description' => 'A mantra of Amitabha, Buddha of Boundless Light, often recited for the deceased and for rebirth in Sukhavati.',
                'tradition_notes' => 'Also widely practiced in Pure Land traditions with related but distinct forms. This practice may require transmission from a qualified teacher.',
                'youtube_url' => 'https://www.youtube.com/watch?v=wy1p5hMFUrQ',
                'section' => MantraSection::Transmission,
                'sort_order' => 24,
            ],
            [
                'name' => 'Vajrasattva hundred-syllable mantra',
                'slug' => 'vajrasattva-100-syllable-mantra',
                'transliteration' => 'Oṃ vajrasattva samayam anupālaya...',
                'description' => 'The long purification mantra of Vajrasattva, often recited as part of ngondro or more extensive purification practice.',
                'tradition_notes' => 'Often recited as part of ngondro or more extensive purification practice. The full text is traditionally received from a teacher.',
                'section' => MantraSection::Transmission,
                'sort_order' => 25,
            ],
            [
                'name' => 'Other / Custom Mantra',
                'slug' => 'other-custom-mantra',
                'transliteration' => null,
                'description' => 'Use this option if your practice is not listed. You may enter the name of the mantra or text you are accumulating.',
                'tradition_notes' => 'This platform is non-sectarian and open to all within the Vajrayana tradition. Mantra practices are taken from the sutras primarily, but one can use whatever text one practices regularly. If a practice requires transmission, follow the guidance of your teacher.',
                'section' => MantraSection::Open,
                'is_custom_option' => true,
                'sort_order' => 99,
            ],
        ];

        foreach ($mantras as $mantra) {
            $existing = Mantra::query()->where('slug', $mantra['slug'])->first();

            Mantra::query()->updateOrCreate(
                ['slug' => $mantra['slug']],
                array_merge($mantra, [
                    'uuid' => $existing?->uuid ?? (string) Str::uuid(),
                    'is_active' => true,
                    'is_custom_option' => $mantra['is_custom_option'] ?? false,
                    'youtube_url' => $mantra['youtube_url'] ?? null,
                    'reference_url' => $mantra['reference_url'] ?? null,
                    'source_sutra' => $mantra['source_sutra'] ?? null,
                ]),
            );
        }
    }
}
