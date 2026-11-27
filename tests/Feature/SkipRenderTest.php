<?php

namespace Tests\Feature;

use App\Livewire\DraftConfirmation;
use App\Livewire\RenderCounter;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Run as-is (partials enabled, the default with PowerGrid 7): both tests FAIL.
 * Run with POWERGRID_PARTIALS_ENABLED=false: both tests PASS.
 */
class SkipRenderTest extends TestCase
{
    public function test_skip_render_prevents_a_re_render(): void
    {
        $component = Livewire::test(RenderCounter::class)->call('ping');

        $this->assertNull($component->effects['html'] ?? null, 'The component re-rendered after skipRender().');
        $this->assertSame(1, $component->get('renders'));
    }

    public function test_confirming_a_one_time_draft_does_not_render_again(): void
    {
        session()->put('draft', 'Draft #1');

        Livewire::test(DraftConfirmation::class)
            ->call('confirm')
            ->assertStatus(200)
            ->assertDispatched('draft-confirmed');
    }
}
