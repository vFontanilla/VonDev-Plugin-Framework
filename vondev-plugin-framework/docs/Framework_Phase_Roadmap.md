# Platform Integration Framework Roadmap

This roadmap tracks the framework enhancements for building future custom WordPress plugins.

## Phase A: Safer Generated Plugins

Status: Complete

- Added opt-in production generation mode.
- Production mode excludes development-only docs, tests, local CLI, generator classes, and npm metadata.
- Production mode removes WP-CLI generator registration from generated plugin bootstraps.
- Production mode trims Composer dev dependencies and dev autoload config.
- Generator keeps normal development mode unchanged.

Commands:

```bash
php bin/vondev make:plugin "Plugin Name"
php bin/vondev make:plugin "Plugin Name" --production
wp vondev make:plugin "Plugin Name" --production
```

## Phase B: Config-Driven Registration

Status: Foundation complete

Goal: Future plugins should add services, REST controllers, AJAX handlers, and hooks through config files instead of editing the central plugin bootstrap.

Implemented:

- `config/services.php` can register additional `ServiceInterface` classes.
- `config/routes.php` can register REST controllers.
- `config/routes.php` can register AJAX handlers.
- `config/hooks.php` can register WordPress actions and filters.
- `config/assets.php` can register additional admin and public assets.
- `config/admin.php` can register additional admin pages.
- A lightweight container can resolve class-typed constructor dependencies for config-driven services, routes, and hook components.
- Bad config logs errors instead of fatalling when possible.

Example REST controller registration:

```php
'rest' => [
    'controllers' => [
        HealthController::class,
    ],
],
```

Example AJAX handler registration:

```php
'ajax' => [
    'actions' => [
        [
            'action' => 'my_plugin_do_thing',
            'controller' => MyAjaxController::class,
            'method' => 'handle',
            'public' => false,
        ],
    ],
],
```

Example hook registration:

```php
'actions' => [
    [
        'hook' => 'init',
        'component' => MyService::class,
        'callback' => 'register',
    ],
],
```

Remaining Phase B candidates:

- Continue moving hard-coded framework behavior into config when new features are added.
- Consider a fuller dependency container only if constructor requirements become more complex.

## Phase C: Module System

Status: Planned

Goal: Organize larger custom plugins into feature modules.

Example:

```text
src/Modules/Booking/BookingModule.php
src/Modules/Payments/PaymentsModule.php
src/Modules/Reports/ReportsModule.php
```

Each module should be able to register its own services, hooks, settings, routes, assets, and integrations.

## Phase D: Database and Migrations

Status: Planned

- Versioned migrations.
- Custom table helpers.
- Activation and upgrade migration runner.
- Safe rollback guidance where practical.

## Phase E: Admin UI Toolkit

Status: Planned

- Reusable tabs.
- Admin notices.
- Status cards.
- Settings sections.
- List-table wrappers.
- Logs/debug screen.
- Connection test controls.

## Phase F: Smarter Generator

Status: Planned

Potential commands:

```bash
php bin/vondev make:module Booking
php bin/vondev make:admin-page Reports
php bin/vondev make:table bookings
php bin/vondev make:settings-section Payments
```

## Phase G: Production Packaging

Status: Planned

- Build upload-ready zip files.
- Validate generated plugin structure before packaging.
- Exclude source maps, tests, docs, and local-only files.
- Optional Composer autoload build step.
