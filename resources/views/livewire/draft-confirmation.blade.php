<div class="card" x-data="{ done: false }" x-on:draft-confirmed.window="done = true">
    <h2>2. One-time draft confirmation</h2>
    <p>Draft: <strong>{{ $draft }}</strong></p>
    <p><code>confirm()</code> deletes the draft and calls <code>$this-&gt;skipRender()</code>.</p>
    <button type="button" wire:click="confirm" x-show="! done">Confirm</button>
    <p class="ok" x-show="done" x-cloak>Confirmed. The component was not rendered again. ✓</p>
    <p class="hint">Expected: "Confirmed ✓". With partials enabled Livewire re-renders, the draft is gone and the request fails with <strong>HTTP 410</strong>.</p>
</div>
