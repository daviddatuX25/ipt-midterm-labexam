# Livewire Contact Form – Setup Instructions

The Laravel Sail project in `livewire-demo/` was created with root-owned files. The Livewire layout, views, and component are already in place; `livewire/livewire` is in `composer.json`. You only need to fix ownership, install the dependency, and start Sail.

## 1. Fix ownership (required)

From the project root (`ipt-midterm-labexam`):

```bash
sudo chown -R $(id -u):$(id -g) livewire-demo
```

## 2. Optional: use port 8080 if port 80 is in use

If `sail up` fails with “port 80 already allocated”, edit `livewire-demo/.env` and add:

```
APP_PORT=8080
APP_URL=http://localhost:8080
```

## 3. Install Livewire and start Sail

```bash
cd livewire-demo
./vendor/bin/sail composer update livewire/livewire --no-interaction
./vendor/bin/sail up -d
```

## 4. Open the app

- **http://localhost:9025**

You should see “Livewire Demo”, the contact form with “Guest” as default name, real-time character count, validation on submit, success message, and the “Message was sent!” alert.

---

**What’s in `livewire-demo/`:** Layout (`resources/views/components/layouts/app.blade.php` and `resources/views/layouts/app.blade.php`), welcome view with `<livewire:contact-form />`, `App\Livewire\ContactForm` (validation, computed `messageLength`, `mount`, `updated`, `dispatch('messageSent')`), and the Blade form with `wire:model`, `@error`, and the event listener.
