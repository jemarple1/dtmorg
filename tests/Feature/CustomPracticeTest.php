<?php

namespace Tests\Feature;

use App\MantraSection;
use App\Models\CustomPractice;
use App\Models\User;
use Tests\TestCase;

class CustomPracticeTest extends TestCase
{
    public function test_guest_cannot_create_a_custom_practice(): void
    {
        $this->get(route('custom-practices.create'))->assertRedirect(route('login'));
    }

    public function test_member_can_add_a_custom_practice(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->post(route('custom-practices.store'), [
                'title' => 'Morning refuge and bodhicitta',
                'description' => 'A short daily recitation before sitting.',
                'practice_text' => 'Sangye cho dang tsog kyi chok nam la',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('custom_practices', [
            'user_id' => $member->id,
            'title' => 'Morning refuge and bodhicitta',
            'requires_transmission' => false,
        ]);
        $this->assertDatabaseHas('mantras', [
            'name' => 'Morning refuge and bodhicitta',
            'is_website_supplied' => false,
            'section' => MantraSection::Open->value,
        ]);
    }

    public function test_member_can_mark_a_shared_practice_as_requiring_transmission(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->post(route('custom-practices.store'), [
                'title' => 'Lineage protector practice',
                'description' => 'A daily protector recitation.',
                'requires_transmission' => '1',
            ])
            ->assertRedirect();

        $practice = CustomPractice::query()->where('title', 'Lineage protector practice')->firstOrFail();

        $this->assertTrue($practice->requires_transmission);
        $this->assertDatabaseHas('mantras', [
            'custom_practice_id' => $practice->id,
            'section' => MantraSection::Transmission->value,
            'is_website_supplied' => false,
        ]);

        $this->get(route('custom-practices.index'))
            ->assertOk()
            ->assertSee('May require transmission')
            ->assertSee('Lineage protector practice');
    }

    public function test_guest_can_heart_a_custom_practice_without_signing_in(): void
    {
        $practice = CustomPractice::factory()->create([
            'title' => 'Evening dedication',
        ]);

        $show = $this->get(route('custom-practices.show', $practice))->assertOk();
        $visitor = $show->getCookie('practice_visitor')?->getValue();

        $this->assertNotEmpty($visitor);

        $this->withCookie('practice_visitor', $visitor)
            ->post(route('custom-practices.like', $practice))
            ->assertRedirect();

        $this->assertDatabaseCount('custom_practice_likes', 1);

        $this->withCookie('practice_visitor', $visitor)
            ->post(route('custom-practices.like', $practice))
            ->assertRedirect();

        $this->assertDatabaseCount('custom_practice_likes', 0);
    }

    public function test_custom_practice_escapes_dangerous_content(): void
    {
        $practice = CustomPractice::factory()->create([
            'title' => 'Practice <script>alert(1)</script>',
            'description' => 'Safe description',
        ]);

        $this->get(route('custom-practices.show', $practice))
            ->assertOk()
            ->assertSee('Practice &lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
