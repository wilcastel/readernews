<?php

namespace Tests\Feature;

use App\Models\Feed;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardMarkAllReadButtonTest extends TestCase
{
    use RefreshDatabase;

    public function test_feed_toolbar_mark_all_read_button_is_a_labelled_broom_icon(): void
    {
        $user = User::factory()->create();
        $feed = Feed::create([
            'user_id' => $user->id,
            'url' => 'https://example.com/main.rss',
            'name' => 'Single',
            'is_rss' => true,
        ]);

        $this->actingAs($user)
            ->get(route('feed.show', $feed))
            ->assertOk()
            ->assertSee('aria-label="Mark all as read"', false)
            ->assertSee('data-icon="broom"', false)
            ->assertDontSee('>Mark All Read', false)
            ->assertSee('aria-label="Vaciar Feed"', false)
            ->assertDontSee('>Vaciar<', false);
    }
}
