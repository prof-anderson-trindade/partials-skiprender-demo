<?php

namespace App\Livewire;

use Livewire\Component;

/**
 * The smallest possible case: an action that asks Livewire NOT to re-render.
 *
 * Without power-components/partials the counter on screen stays at 1 no matter
 * how many times you click. With partials enabled every click re-renders.
 */
class RenderCounter extends Component
{
    public int $renders = 0;

    public function ping(): void
    {
        $this->skipRender();
    }

    public function render()
    {
        $this->renders++;

        return view('livewire.render-counter');
    }
}
