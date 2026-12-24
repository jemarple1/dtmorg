<?php

namespace App\Support;

use App\MantraSection;

class MantraCatalog
{
    /**
     * Canonical practices supplied by the website.
     *
     * @return list<array{
     *     name: string,
     *     slug: string,
     *     transliteration: string|null,
     *     description: string,
     *     tradition_notes: string,
     *     source_sutra?: string,
     *     reference_url?: string,
     *     youtube_url?: string,
     *     section: MantraSection,
     *     is_custom_option?: bool,
     *     sort_order: int
     * }>
     */
    public static function records(): array
    {
        return [
            [
                'name' => 'Sūtra of Boundless Life',
                'slug' => 'sutra-boundless-life',
                'transliteration' => 'oṃ namo bhagavate aparimitāyur-jñāna-suviniścita-tejo-rājāya tathāgatāya arhate samyak saṃbuddhāya | tadyathā | oṃ puṇye puṇye mahā-puṇye \'parimita-puṇye \'parimita-puṇya-jñāna-saṃbhāropacite | oṃ sarva-saṃskāra-pariśuddhe dharmate gagana-samudgate svabhāva-viśuddhe mahā-naya-parivāre svāhā',
                'description' => 'The mantra of the Sūtra of Boundless Life and Wisdom, taught for long life, merit, and wisdom.',
                'tradition_notes' => 'This mantra is drawn from the sutra and is open to all. You may use the text you practice regularly.',
                'source_sutra' => 'Ārya-aparimitāyurjñāna-nāma-mahāyāna-sūtra',
                'reference_url' => 'https://www.lotsawahouse.org/words-of-the-buddha/sutra-boundless-life',
                'section' => MantraSection::Open,
                'sort_order' => 1,
            ],
            [
                'name' => 'Medicine Buddha Dhāraṇī',
                'slug' => 'medicine-buddha-mantra',
                'transliteration' => 'Tadyathā oṃ bhaiṣajye bhaiṣajye mahābhaiṣajye samudgate svāhā',
                'description' => 'Bhaiṣajyaguru. Pacifies physical and mental illness and relieves suffering; standard in both East Asian and Tibetan daily practices.',
                'tradition_notes' => 'This dharani is drawn from the sutras and is open to all. Recite it for the benefit of those who are ill, without claiming medical outcomes. You may use the text you practice regularly.',
                'source_sutra' => 'Bhaiṣajyaguruvaidūryaprabharāja Sūtra',
                'section' => MantraSection::Open,
                'sort_order' => 2,
            ],
            [
                'name' => 'Heart Sutra Mantra',
                'slug' => 'heart-sutra-mantra',
                'transliteration' => 'Gate gate pāragate pārasaṃgate bodhi svāhā',
                'description' => 'Prajñāpāramitā Dhāraṇī. Gate gate pāragate pārasaṃgate bodhi svāhā—summarizes the perfection of wisdom and emptiness; chanted universally across Mahāyāna schools.',
                'tradition_notes' => 'This mantra is found in the sutra and is open to all. You may use the text you practice regularly.',
                'source_sutra' => 'Prajñāpāramitāhṛdaya Sūtra',
                'section' => MantraSection::Open,
                'sort_order' => 3,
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
                'tradition_notes' => 'This is the basic six-syllable form. This practice may require transmission from a qualified teacher.',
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
    }

    /**
     * @return list<string>
     */
    public static function slugs(): array
    {
        return array_column(self::records(), 'slug');
    }

    /**
     * @return list<string>
     */
    public static function retiredSlugs(): array
    {
        return [
            'usnisavijaya-dharani',
            'great-compassion-dharani',
            'aparimitayus-dharani',
            'shurangama-dharani',
            'pure-land-rebirth-dharani',
            'sitatapatra-dharani',
            'vajrasattva-100-syllable-mantra',
        ];
    }
}
