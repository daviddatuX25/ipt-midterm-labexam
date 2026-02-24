# Livewire Contact Form (Laravel Sail)

Real-time contact form built with **Laravel** and **Livewire**, running in **Docker** via **Laravel Sail** (PHP, Composer, NPM, and the app server all run in containers).

## Quick start

1. **Fix ownership** (project was created with root-owned files):
   ```bash
   sudo chown -R $(id -u):$(id -g) livewire-demo
   ```
2. **Install Livewire and start Sail:**
   ```bash
   cd livewire-demo
   ./vendor/bin/sail composer update livewire/livewire --no-interaction
   ./vendor/bin/sail up -d
   ```
3. Open **http://localhost:9025** (app port is set to 9025 in `.env`).

See **[SETUP-INSTRUCTIONS.md](SETUP-INSTRUCTIONS.md)** for details and troubleshooting (e.g. if port 5173 is in use, set `VITE_PORT=5174` in `.env`).

## What’s included

- **Layout:** `resources/views/layouts/app.blade.php` with `@livewireStyles`, `{{ $slot }}`, `@livewireScripts`
- **Welcome:** `resources/views/welcome.blade.php` mounting `<livewire:contact-form />`
- **Component:** `App\Livewire\ContactForm` with:
  - Properties: `$name`, `$message`
  - `mount()` defaulting name to "Guest"
  - `submit()` with validation (name min 3, message min 5), flash message, reset, and `messageSent` event
  - Computed `messageLength`
  - Lifecycle `updated($property)`
- **View:** Form with `wire:model`, `@error`, real-time character count, and JS listener for `messageSent`

All app code lives under **`livewire-demo/`**.
