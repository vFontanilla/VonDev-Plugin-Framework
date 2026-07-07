# VonDev Framework v3

## AI-First WordPress Plugin Development Framework

### Master Blueprint

> **Mission:** Build a reusable, enterprise-grade framework that becomes
> the foundation of every future WordPress plugin.

------------------------------------------------------------------------

# Vision

The VonDev Framework is not a plugin.

It is a development platform that sits between WordPress and every
plugin I build.

``` text
WordPress
    │
    ▼
VonDev Framework
    │
    ├── Booking Plugin
    ├── Membership Plugin
    ├── CRM Plugin
    ├── Inventory Plugin
    ├── WooCommerce Extension
    ├── Elementor Extension
    ├── REST API Plugin
    ├── Webhook Plugin
    └── Future Products
```

Every plugin shares the same architecture, services, coding standards,
tooling, and AI instructions.

------------------------------------------------------------------------

# Design Principles

-   AI-first architecture
-   SOLID principles
-   PSR-4 / PSR-12
-   WordPress Coding Standards
-   Security by default
-   Dependency injection
-   Modular design
-   Event-driven architecture
-   Testability
-   Performance
-   Developer experience

------------------------------------------------------------------------

# Technology Stack

-   PHP 8.2+
-   WordPress (latest)
-   Composer
-   PSR-4 Autoloading
-   npm
-   ESLint
-   Prettier
-   PHP_CodeSniffer (WPCS)
-   PHPUnit
-   GitHub Actions
-   WP-CLI

------------------------------------------------------------------------

# High-Level Architecture

``` text
WordPress
    │
Bootstrap (plugin.php)
    │
Application
    │
Kernel
    │
Service Container
    │
───────────────────────────────────────────────
Core Services
───────────────────────────────────────────────
Assets
Configuration
Hooks
Logger
Events
Validation
Security
Scheduler
Notifications
Templates
───────────────────────────────────────────────
Application Services
───────────────────────────────────────────────
Repositories
Business Services
REST Controllers
AJAX Controllers
Middleware
DTO
Integrations
───────────────────────────────────────────────
Features
───────────────────────────────────────────────
WooCommerce
Elementor
PMPro
ACF
Gravity Forms
Custom Modules
```

------------------------------------------------------------------------

# Folder Structure

``` text
plugin/
│
├── plugin.php
├── uninstall.php
├── composer.json
├── package.json
├── README.md
│
├── .ai/
│   ├── rules.md
│   ├── architecture.md
│   ├── prompts.md
│   └── examples.md
│
├── assets/
│   ├── css/
│   ├── js/
│   ├── images/
│   └── fonts/
│
├── config/
│   ├── app.php
│   ├── services.php
│   ├── hooks.php
│   ├── routes.php
│   ├── assets.php
│   └── integrations.php
│
├── routes/
│   ├── rest.php
│   ├── ajax.php
│   ├── admin.php
│   └── frontend.php
│
├── src/
│   ├── Core/
│   ├── Container/
│   ├── Contracts/
│   ├── Traits/
│   ├── Helpers/
│   ├── Services/
│   ├── Repositories/
│   ├── DTO/
│   ├── Validation/
│   ├── Middleware/
│   ├── Events/
│   ├── Listeners/
│   ├── Notifications/
│   ├── Scheduler/
│   ├── Assets/
│   ├── Routing/
│   ├── Ajax/
│   ├── Rest/
│   ├── Integrations/
│   ├── Admin/
│   ├── Frontend/
│   └── Exceptions/
│
├── templates/
├── tests/
├── languages/
└── vendor/
```

------------------------------------------------------------------------

# Framework Components

## Application

Responsibilities:

-   Boot framework
-   Load configuration
-   Register services
-   Start kernel

## Kernel

Responsible for:

1.  Register services
2.  Register hooks
3.  Register routes
4.  Register integrations
5.  Boot application

## Service Container

All shared services are resolved here.

Examples:

-   Logger
-   Assets
-   Router
-   Settings
-   Scheduler
-   Notifications

Never instantiate shared services directly.

## Hook Manager

A single class manages all:

-   add_action()
-   add_filter()

Hooks should never be scattered across the codebase.

## Asset Manager

Features:

-   CSS
-   JavaScript
-   Versioning
-   Localization
-   Cache busting
-   Conditional loading

Inline JavaScript and CSS are prohibited except when WordPress
explicitly requires them.

## Configuration

All configuration belongs in the `config/` directory.

No magic values.

## Routing

Routes are defined separately:

-   REST
-   AJAX
-   Admin
-   Frontend

Controllers stay thin and delegate business logic to services.

## Services

Business logic lives here.

Examples:

-   BookingService
-   CheckoutService
-   MembershipService
-   PricingService

## Repository Pattern

All database access belongs here.

Never perform database queries inside:

-   Controllers
-   Templates
-   AJAX handlers

## DTO

Strongly typed objects passed between layers.

## Validation

Every request has its own validator.

## Event System

Flow:

``` text
Booking Created
        │
        ▼
Fire Event
        │
        ▼
Listeners
 ├── Email
 ├── CRM
 ├── Rewards
 ├── Analytics
 └── Webhooks
```

Modules remain loosely coupled.

## Notification System

Unified interface supporting:

-   Email
-   Admin Notices
-   Slack
-   Discord
-   SMS
-   Webhooks

## Scheduler

Wrapper around WP-Cron with consistent APIs.

## Middleware

Support reusable request pipelines.

Examples:

-   Authentication
-   Membership checks
-   Capability checks
-   Nonce verification

## Integration Layer

Auto-detect and initialize integrations only when available.

Supported targets:

-   WooCommerce
-   Elementor
-   PMPro
-   ACF
-   Gravity Forms
-   Dokan
-   Stripe
-   Clio
-   Zapier
-   HubSpot

------------------------------------------------------------------------

# AI Development Rules

Every AI coding assistant should follow these rules:

1.  Preserve architecture.
2.  One class = one responsibility.
3.  Prefer services over procedural code.
4.  Controllers must remain thin.
5.  Repository handles database access.
6.  Never introduce inline JavaScript.
7.  Use dependency injection where practical.
8.  Follow namespaces and PSR standards.
9.  Escape, sanitize, and validate all data.
10. Generate production-ready code.

------------------------------------------------------------------------

# CLI Roadmap

``` text
wp vondev make:plugin
wp vondev make:service
wp vondev make:repository
wp vondev make:event
wp vondev make:listener
wp vondev make:middleware
wp vondev make:validator
wp vondev make:rest
wp vondev make:ajax
wp vondev make:integration
wp vondev make:shortcode
wp vondev make:cpt
wp vondev make:taxonomy
wp vondev make:settings
```

------------------------------------------------------------------------

# Testing Strategy

-   Unit Tests
-   Integration Tests
-   REST Tests
-   AJAX Tests
-   WooCommerce Tests
-   Elementor Tests

------------------------------------------------------------------------

# CI/CD Pipeline

On every push:

1.  Install Composer dependencies
2.  Install npm dependencies
3.  Run PHP linting
4.  Run JavaScript linting
5.  Execute PHPUnit
6.  Build assets
7.  Package plugin
8.  Create release (optional)

------------------------------------------------------------------------

# Multi-Phase Roadmap

## Phase 1 -- Foundation

-   Application
-   Kernel
-   Container
-   Hook Manager
-   Asset Manager
-   Logger

## Phase 2 -- Core Services

-   Configuration
-   Services
-   Repositories
-   DTO
-   Validation

## Phase 3 -- Communication

-   REST Framework
-   AJAX Framework
-   Middleware
-   Event System

## Phase 4 -- Framework Features

-   Settings Builder
-   Template Loader
-   Notifications
-   Scheduler

## Phase 5 -- Integrations

-   WooCommerce
-   Elementor
-   PMPro
-   ACF
-   Gravity Forms
-   Stripe
-   Clio

## Phase 6 -- Developer Experience

-   WP-CLI Generator
-   GitHub Actions
-   Documentation Generator
-   AI Templates

## Phase 7 -- Future Vision

-   Visual Plugin Generator
-   AI Architecture Inspector
-   AI Documentation Generator
-   AI Code Templates
-   Framework Marketplace

------------------------------------------------------------------------

# End Goal

The VonDev Framework should become the single foundation for every
future plugin.

A new project should require only:

``` bash
wp vondev make:plugin AwesomePlugin
```

Within seconds, the framework should generate a production-ready plugin
with architecture, tooling, testing, documentation, and AI guidance
already in place.

The objective is consistency, maintainability, scalability, and an
exceptional developer experience for both humans and AI coding
assistants.
