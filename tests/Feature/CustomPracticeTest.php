<?php

namespace Tests\Feature;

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
        ]);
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
