<?php

namespace App\Support;

use App\MantraSection;
use App\PracticeCategory;

class PracticeCatalog
{
    /**
     * Additional website practices beyond the mantra library.
     *
     * @return list<array{
     *     name: string,
     *     slug: string,
     *     transliteration: string|null,
     *     description: string,
     *     tradition_notes: string,
     *     section: MantraSection,
     *     category: PracticeCategory,
     *     sort_order: int
     * }>
     */
    public static function records(): array
    {
        return [
            [
                'name' => 'Dedicate your daily practice',
                'slug' => 'dedicate-daily-practice',
                'transliteration' => null,
                'description' => 'Offer the practice you already do each day. Add your name and email to receive the entire prayer list, then dedicate the merit.',
                'tradition_notes' => 'This is the main daily path on the website. You may use whatever practice you already keep.',
                'section' => MantraSection::Open,
                'category' => PracticeCategory::Daily,
                'sort_order' => 0,
            ],
            [
                'name' => 'Refuge',
                'slug' => 'refuge',
                'transliteration' => null,
                'description' => 'Take refuge in the Buddha, Dharma, and Sangha, and dedicate that refuge for the benefit of all beings.',
                'tradition_notes' => 'Refuge is a foundational practice. Follow the form you have received from a qualified teacher when one is required in your tradition.',
                'section' => MantraSection::Open,
                'category' => PracticeCategory::Foundational,
                'sort_order' => 1,
            ],
            [
                'name' => 'Bodhicitta',
                'slug' => 'bodhicitta',
                'transliteration' => null,
                'description' => 'Generate the wish to awaken for the sake of all beings, and dedicate that intention.',
                'tradition_notes' => 'Bodhicitta is the altruistic intention at the heart of Mahayana practice.',
                'section' => MantraSection::Open,
                'category' => PracticeCategory::Foundational,
                'sort_order' => 2,
            ],
            [
                'name' => 'Tonglen',
                'slug' => 'tonglen',
                'transliteration' => null,
                'description' => 'Take in the suffering of others and send out relief, love, and merit.',
                'tradition_notes' => 'Tonglen is a mind-training practice of exchanging self and other. Practice according to the instruction you have received.',
                'section' => MantraSection::Open,
                'category' => PracticeCategory::Foundational,
                'sort_order' => 3,
            ],
            [
                'name' => 'Four Immeasurables',
                'slug' => 'four-immeasurables',
                'transliteration' => null,
                'description' => 'Cultivate loving-kindness, compassion, joy, and equanimity for all beings.',
                'tradition_notes' => 'The Four Immeasurables are a foundational Mahayana contemplation.',
                'section' => MantraSection::Open,
                'category' => PracticeCategory::Foundational,
                'sort_order' => 4,
            ],
            [
                'name' => 'Seven-limb prayer',
                'slug' => 'seven-limb-prayer',
                'transliteration' => null,
                'description' => 'Offer prostration, offering, confession, rejoicing, requesting teaching, requesting the teachers to remain, and dedication.',
                'tradition_notes' => 'The seven-limb prayer is a common preliminary to many practices.',
                'section' => MantraSection::Open,
                'category' => PracticeCategory::Foundational,
                'sort_order' => 5,
            ],
            [
                'name' => 'Offering lamps',
                'slug' => 'offering-lamps',
                'transliteration' => null,
                'description' => 'Offer light to dispel darkness and dedicate that offering toward the prayer requests.',
                'tradition_notes' => 'Lamp offerings are made for wisdom, clarity, and the benefit of beings.',
                'section' => MantraSection::Open,
                'category' => PracticeCategory::Offering,
                'sort_order' => 1,
            ],
            [
                'name' => 'Prayer flags',
                'slug' => 'prayer-flags',
                'transliteration' => null,
                'description' => 'Raise or dedicate prayer flags so the blessings may spread with the wind.',
                'tradition_notes' => 'Prayer flags carry prayers and mantras for the benefit of all who are touched by the wind.',
                'section' => MantraSection::Open,
                'category' => PracticeCategory::Offering,
                'sort_order' => 2,
            ],
            [
                'name' => 'Sang and incense',
                'slug' => 'sang-incense',
                'transliteration' => null,
                'description' => 'Offer sang or incense, purifying the space and dedicating the fragrance of practice.',
                'tradition_notes' => 'Smoke offerings are made to purify, invite blessings, and dedicate merit.',
                'section' => MantraSection::Open,
                'category' => PracticeCategory::Offering,
                'sort_order' => 3,
            ],
            [
                'name' => 'Water offerings',
                'slug' => 'water-offerings',
                'transliteration' => null,
                'description' => 'Offer water bowls with a pure motivation and dedicate the merit.',
                'tradition_notes' => 'Water offerings are a simple daily offering practice.',
                'section' => MantraSection::Open,
                'category' => PracticeCategory::Offering,
                'sort_order' => 4,
            ],
            [
                'name' => 'Flower offerings',
                'slug' => 'flower-offerings',
                'transliteration' => null,
                'description' => 'Offer flowers as a gesture of beauty, impermanence, and generosity.',
                'tradition_notes' => 'Flower offerings are made with the wish that beings may flourish in virtue.',
                'section' => MantraSection::Open,
                'category' => PracticeCategory::Offering,
                'sort_order' => 5,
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
}
