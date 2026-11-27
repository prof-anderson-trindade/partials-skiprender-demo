# partials vs `skipRender()` — minimal reproduction

Installing `power-components/livewire-powergrid` 7 (which pulls `power-components/partials`) breaks
`$this->skipRender()` in **every** Livewire component of the application, including components that have
nothing to do with PowerGrid.

This app has no PowerGrid table at all. It is a fresh Laravel app with Livewire 4 and PowerGrid 7 installed,
and two tiny Livewire components on one page. Neither component uses partials.

The partials README says that with `POWERGRID_PARTIALS_ENABLED=false` "Livewire behaves exactly as usual". The
expectation here is the same for components that do not use partials while the package is enabled.

Checked against the `1.x` branch as of 2026-11-27: `src/DataStoreOverride.php` is unchanged since v0.2.0.

The partials JavaScript import is intentionally not set up: the extra render happens on the server, before any
JavaScript runs, as the PHPUnit test below shows.

| Package | Version |
|---|---|
| laravel/framework | 13.44.1 |
| livewire/livewire | 4.4.10 |
| power-components/livewire-powergrid | 7.0.2 |
| power-components/partials | 0.2.0 |

## Run it

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve        # or serve the folder with Laravel Herd / Valet
```

Open the home page.

### 1. Render counter (`app/Livewire/RenderCounter.php`)

The button calls `ping()`, whose only line is `$this->skipRender()`.

- **Expected (native Livewire):** "Renders: 1" never changes.
- **Actual with partials:** the number goes up on every click (1 → 2 → 3 → 4).

### 2. One-time draft confirmation (`app/Livewire/DraftConfirmation.php`)

`confirm()` deletes a one-time draft from the session and calls `$this->skipRender()`, because the screen is done.
`render()` cannot run again after that (the draft is gone), so it aborts with 410.

- **Expected (native Livewire):** "Confirmed. The component was not rendered again. ✓"
- **Actual with partials:** Livewire renders the component again, the draft is missing and the request fails with
  **HTTP 410** (Livewire's error modal opens).

### Compare with native behaviour

Add `POWERGRID_PARTIALS_ENABLED=false` to `.env` and reload: the counter stays at 1 and the confirmation works.
The banner at the top of the page shows which mode is active.

## Automated reproduction

```bash
php artisan test --filter=SkipRenderTest                                # 2 failed (partials enabled, the default)
POWERGRID_PARTIALS_ENABLED=false php artisan test --filter=SkipRenderTest  # 2 passed
```

Output with partials enabled:

```
SkipRenderTest::test_skip_render_prevents_a_re_render
  The component re-rendered after skipRender().
SkipRenderTest::test_confirming_a_one_time_draft_does_not_render_again
  Expected response status code [200] but received 410.
```

## Cause

`PartialsServiceProvider::register()` binds `Livewire\Mechanisms\DataStore` to
`PowerComponents\Partials\DataStoreOverride` for the whole application. During any Livewire request the override:

- drops every write of `skipRender` (`set()` returns early), and
- answers every read of `skipRender` with `PartialsHook::shouldSkipRender()`, which returns `false` when the
  component has no partial fragments.

So a component that asked not to be rendered is rendered anyway.

## Suggested fix

Keep the native value and only let partials *add* a skip when it has fragments to send:

```php
public function get($instance, $key, $default = null): mixed
{
    $native = parent::get($instance, $key, $default);

    if ($key !== 'skipRender' || ! Livewire::isLivewireRequest()) {
        return $native;
    }

    try {
        $hook = app(PartialsHook::class);
        $hook->setComponent($instance);

        return $native ?: $hook->shouldSkipRender(); // keep the native value: it may be the HTML passed to skipRender($html), e.g. lazy placeholders
    } catch (\Throwable) {
        return $native;
    }
}

public function set($instance, $key, $value)
{
    parent::set($instance, $key, $value); // do not drop native writes
}
```

`PartialsHook::hydrate()` already unsets `skipRender` at the start of each request, so writing it through does not
leak between requests. If dropping the write is needed for some PowerGrid flow, an alternative is to scope the
override to components that use partials and fall back to `parent::get()` / `parent::set()` for everything else.

## Workaround until a fix is released

Re-bind `DataStore` after `PartialsServiceProvider::register()` (for example in an `app->booting()` callback) with a
subclass of `DataStoreOverride` that implements the suggested fix: reads and writes go through
`Livewire\Mechanisms\DataStore`, and `skipRender` is the native value when set (it may be the HTML passed to `skipRender($html)`, used by lazy placeholders — never cast it to bool), otherwise `parent::get()`. This keeps partial rendering
working in any component that uses partials and also restores `#[Renderless]`, which relies on the same flag.

```php
use Livewire\Mechanisms\DataStore;
use PowerComponents\Partials\DataStoreOverride;

class NativeSkipRenderDataStore extends DataStoreOverride
{
    public function get($instance, $key, $default = null): mixed
    {
        $native = DataStore::get($instance, $key, $default);

        if ($key !== 'skipRender') {
            return $native;
        }

        return $native ?: parent::get($instance, $key, $default); // never cast: skipRender($html) stores the placeholder HTML
    }

    public function set($instance, $key, $value): void
    {
        DataStore::set($instance, $key, $value);
    }
}

// In a service provider's register():
$this->app->booting(function () {
    if (config('powergrid-partials.enabled')) {
        $this->app->singleton(DataStore::class, NativeSkipRenderDataStore::class);
    }
});
```
