<?php

namespace App\Livewire;

use Livewire\Component;

/**
 * The real-world case: a confirmation screen for a one-time draft.
 *
 * confirm() consumes the draft and calls skipRender(), because the screen is done.
 * Rendering again after that is impossible (the draft is gone), so render() aborts
 * with 410. Without partials this never happens; with partials enabled, clicking
 * "Confirm" re-renders and the request fails with HTTP 410.
 */
class DraftConfirmation extends Component
{
    public bool $confirmed = false;

    public function confirm(): void
    {
        session()->forget('draft');

        $this->skipRender();
        $this->dispatch('draft-confirmed');
    }

    public function render()
    {
        $draft = session('draft');

        abort_if($draft === null, 410, 'Draft already consumed: this component should not have rendered again.');

        return view('livewire.draft-confirmation', ['draft' => $draft]);
    }
}
