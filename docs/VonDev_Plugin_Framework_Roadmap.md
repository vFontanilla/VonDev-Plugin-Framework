# VonDev Plugin Framework

**Version:** 1.0  
**Author:** Von Cedric F. Sorreño

---

# Vision

The **VonDev Plugin Framework** is my personal WordPress plugin
boilerplate designed to eliminate repetitive setup work. Every new
plugin starts from this framework so I can focus on business logic
instead of rebuilding the same architecture.

## Goals

- Modern WordPress architecture
- No inline JavaScript or CSS
- Object-Oriented PHP
- PSR-4 autoloading
- Modular components
- Reusable integrations
- Production-ready structure
- Easy maintenance
- Easy debugging
- AI-friendly architecture

---

# Recommended Folder Structure

```text
plugin-name/
|
|-- plugin-name.php
|-- uninstall.php
|-- readme.md
|-- composer.json
|-- package.json
|
|-- assets/
|   |-- css/
|   |   |-- admin.css
|   |   `-- public.css
|   |-- js/
|   |   |-- admin.js
|   |   `-- public.js
|   `-- images/
|
|-- src/
|   |-- Core/
|   |   |-- Plugin.php
|   |   |-- Loader.php
|   |   |-- Activator.php
|   |   |-- Deactivator.php
|   |   |-- Logger.php
|   |   `-- Assets.php
|   |
|   |-- Admin/
|   |-- Frontend/
|   |-- Ajax/
|   |-- Rest/
|   |-- Integrations/
|   |-- Services/
|   |-- Shortcodes/
|   |-- Widgets/
|   |-- Helpers/
|   |-- Traits/
|   `-- Interfaces/
|
|-- templates/
|-- languages/
`-- vendor/
```

---

# Core Principles

## 1. Never Use Inline JavaScript

Load JavaScript through WordPress.

```php
wp_enqueue_script(
    'plugin-public',
    PLUGIN_URL . 'assets/js/public.js',
    ['jquery'],
    PLUGIN_VERSION,
    true
);
```

Benefits:

- Browser caching
- Debugging
- IDE support
- Version control
- Reusable code

---

## 2. Never Hardcode PHP Values in JavaScript

Use:

```php
wp_localize_script(
    'plugin-public',
    'VonDev',
    [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('vondev'),
    ]
);
```

---

## 3. Separate Admin and Frontend

```text
admin.js
admin.css

public.js
public.css
```

Only load what is needed.

---

## 4. Use Object-Oriented PHP

Avoid procedural files with hundreds of hooks.

Example responsibilities:

- Plugin
- Loader
- Assets
- Logger
- Settings
- AJAX
- REST API
- WooCommerce Integration

Each class should have a single responsibility.

---

## 5. Use Namespaces

```php
namespace VonDev\Plugin\Core;
```

Prevents collisions with other plugins.

---

## 6. Use Composer (PSR-4)

```json
{
  "autoload": {
    "psr-4": {
      "VonDev\\Plugin\\": "src/"
    }
  }
}
```

No more manual `require_once`.

---

## 7. Centralized Loader

The loader registers all actions and filters.

Responsibilities:

- `add_action()`
- `add_filter()`
- Register hooks
- Boot services

---

## 8. Asset Manager

One class controls:

- CSS
- JavaScript
- Versioning
- Conditional loading

---

## 9. Logger

Create a reusable logger.

```php
Logger::info('Plugin initialized');
Logger::error('Webhook failed');
```

Possible outputs:

- `error_log()`
- `uploads/plugin-name/log.txt`

---

## 10. Helper Library

Examples:

- Current user helpers
- Capability helpers
- Debugging helpers
- Sanitization
- Formatting
- Date utilities

---

## 11. REST API Module

Store every endpoint inside:

```text
src/Rest/
```

Example:

```text
/wp-json/vondev/v1/webhook
```

Perfect for:

- CRM
- Zapier
- Clio
- Stripe
- Webhooks

---

## 12. AJAX Module

Separate:

```text
Admin AJAX
Frontend AJAX
```

Never mix them.

---

## 13. Integration Layer

```text
WooCommerce
Elementor
PMPro
ACF
Gravity Forms
Dokan
HelpScout
```

Only initialize if the dependency exists.

---

## 14. Template Loader

Never echo long HTML.

Instead:

```text
templates/
card.php
modal.php
checkout.php
```

---

## 15. Settings API

Reusable settings builder supporting:

- Text
- Number
- Select
- Checkbox
- Media
- Repeater
- API Keys

---

## 16. Plugin Lifecycle

Separate classes:

- Activator
- Deactivator
- Uninstall

Never mix installation logic inside the bootstrap file.

---

## 17. Constants

```php
define('PLUGIN_VERSION', '1.0.0');
define('PLUGIN_PATH', plugin_dir_path(__FILE__));
define('PLUGIN_URL', plugin_dir_url(__FILE__));
```

---

## 18. Coding Standards

PHP:

- WordPress Coding Standards
- PHP_CodeSniffer

JavaScript:

- ESLint
- Prettier

---

## 19. Development Tools

Recommended:

- Composer
- npm
- ESLint
- Prettier
- PHP_CodeSniffer
- Git
- GitHub
- VS Code

---

# Suggested Modules

- Authentication
- Assets
- Settings
- Logger
- AJAX
- REST API
- Shortcodes
- Custom Post Types
- Taxonomies
- Widgets
- Elementor
- WooCommerce
- PMPro
- ACF
- Gravity Forms
- Webhooks
- Cron Jobs
- Notifications
- Licensing (optional)

---

# Plugin Creation Workflow

1. Copy the framework.
2. Rename the plugin.
3. Update namespace.
4. Update constants.
5. Run `composer install`.
6. Run `composer dump-autoload`.
7. Run `npm install`.
8. Build the business logic.
9. Test.
10. Release.

---

# Future CLI Generator

Long-term goal:

```text
vondev make:plugin BookingEngine
```

Automatically generates:

- Folder structure
- Namespace
- Bootstrap
- Composer
- Assets
- REST module
- AJAX module
- Logger
- Settings
- Integrations
- Templates

---

# Future VonDev Ecosystem

- VonDev Plugin Framework
- VonDev Settings Framework
- VonDev Logger
- VonDev REST Framework
- VonDev Webhook Manager
- VonDev WooCommerce Toolkit
- VonDev Elementor Toolkit
- VonDev PMPro Toolkit
- VonDev AI Toolkit

---

# Long-Term Vision

Instead of creating WordPress plugins from scratch, every project starts
with the VonDev Plugin Framework. This provides a consistent
architecture, reusable modules, modern development practices, and a
scalable foundation that grows with future projects.
