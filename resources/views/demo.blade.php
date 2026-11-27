<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>partials vs skipRender()</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 46rem; margin: 2rem auto; padding: 0 1rem; color: #18181b; line-height: 1.5; }
        code { background: #f4f4f5; padding: .1rem .3rem; border-radius: .25rem; }
        .status { padding: .75rem 1rem; border-radius: .5rem; border: 1px solid; margin-bottom: 1.5rem; }
        .status.on { background: #fef2f2; border-color: #fecaca; }
        .status.off { background: #f0fdf4; border-color: #bbf7d0; }
        .card { border: 1px solid #e4e4e7; border-radius: .5rem; padding: 1rem 1.25rem; margin-bottom: 1.25rem; }
        .card h2 { margin: 0 0 .5rem; font-size: 1.1rem; }
        .big { font-size: 1.5rem; margin: .5rem 0; }
        button { font: inherit; padding: .4rem .9rem; border-radius: .375rem; border: 1px solid #d4d4d8; background: #fff; cursor: pointer; }
        .hint { color: #52525b; font-size: .9rem; }
        .ok { color: #15803d; font-weight: 600; }
        [x-cloak] { display: none; }
    </style>
    @livewireStyles
</head>
<body>
    <h1>power-components/partials disables <code>skipRender()</code></h1>

    @if ($partialsEnabled)
        <div class="status on">
            <strong>partials: ENABLED</strong> (default when PowerGrid 7 is installed). Both examples below misbehave.
            Set <code>POWERGRID_PARTIALS_ENABLED=false</code> in <code>.env</code> to compare.
        </div>
    @else
        <div class="status off">
            <strong>partials: DISABLED</strong> (<code>POWERGRID_PARTIALS_ENABLED=false</code>). This is native Livewire behaviour.
        </div>
    @endif

    <p>None of these components use PowerGrid. The app only has <code>power-components/livewire-powergrid</code> installed
        (which pulls <code>power-components/partials</code>). <a href="{{ route('reset') }}">Reset the demo</a></p>

    <livewire:render-counter />
    <livewire:draft-confirmation />

    @livewireScripts
</body>
</html>
