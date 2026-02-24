# Tutorial checklist – Real-Time Contact Form (Laravel Livewire)

We followed the tutorial with **Docker (Sail)** instead of local PHP/Composer. No `npm run dev` or `npm run build` is required for this demo: the layout uses only `@livewireStyles` and `@livewireScripts` (no Vite).

| Step | Tutorial | Our implementation |
|------|----------|--------------------|
| **1** | Create Laravel project, `php artisan serve` | `laravel.build/livewire-demo?with=mysql` → Sail, app on port **9025** |
| **2** | `composer require livewire/livewire` | `sail composer update livewire/livewire` |
| **3** | `php artisan make:livewire contact-form` | Same (component + view created) |
| **4** | Layout in `resources/views/layouts/app.blade.php` with `{{ $slot }}`, `@livewireStyles`, `@livewireScripts` | Same; also in `resources/views/components/layouts/app.blade.php` so `<x-layouts.app>` works. |
| **5** | `welcome.blade.php`: `<x-layouts.app><livewire:contact-form /></x-layouts.app>` | Same |
| **6** | Form UI: `wire:submit.prevent="submit"`, `wire:model="name"`, `wire:model="message"`, `@error` | Same |
| **7** | `ContactForm.php`: `$name`, `$message`, `submit()`, `render()` | Same |
| **8** | Validation in `submit()`, flash success, `$this->reset()`, show success in Blade | Same |
| **9** | Character count: `{{ strlen($message) }}` | Same (then moved to computed) |
| **10** | Computed: `getMessageLengthProperty()`, Blade `{{ $this->messageLength }}` | Same |
| **11** | `mount()` (default "Guest"), `updated($property)` | Same |
| **12** | `$this->dispatch('messageSent')`, JS `Livewire.on('messageSent', …)` | Same |
| **13** | Reusable `<livewire:contact-form />` | Same |

**Final output:** Form, validation, real-time updates, lifecycle hooks, computed properties, events, layouts & slots, reusable component — all in place.
