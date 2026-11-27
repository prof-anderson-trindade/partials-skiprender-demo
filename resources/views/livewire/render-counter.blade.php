<div class="card">
    <h2>1. Render counter</h2>
    <p>The button calls an action that only does <code>$this-&gt;skipRender()</code>.</p>
    <p class="big">Renders: <strong data-test="renders">{{ $renders }}</strong></p>
    <button type="button" wire:click="ping">Call ping() (skipRender)</button>
    <p class="hint">Expected: stays at <strong>1</strong>. With partials enabled it goes up on every click.</p>
</div>
