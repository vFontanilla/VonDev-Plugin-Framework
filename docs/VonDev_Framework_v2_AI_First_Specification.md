# VonDev Framework v2

## AI-First WordPress Plugin Framework Specification

> **Purpose**
>
> Build a reusable, scalable, AI-friendly WordPress framework that
> serves as the foundation for every future plugin.

------------------------------------------------------------------------

# Design Philosophy

## Goals

-   AI-readable architecture
-   PSR-4 compliant
-   SOLID principles
-   WordPress Coding Standards
-   Minimal bootstrap
-   Modular
-   Testable
-   Easy to extend
-   Performance first
-   Enterprise ready

------------------------------------------------------------------------

# Tech Stack

-   PHP 8.2+
-   WordPress Latest
-   Composer
-   PSR-4
-   npm
-   ESLint
-   Prettier
-   PHP_CodeSniffer (WordPress)
-   PHPUnit
-   GitHub Actions

------------------------------------------------------------------------

# Architecture

``` text
plugin/
│
├── plugin.php
├── uninstall.php
├── composer.json
├── package.json
├── README.md
│
├── assets/
│   ├── css/
│   ├── js/
│   ├── images/
│   └── fonts/
│
├── config/
│   ├── app.php
│   ├── integrations.php
│   ├── routes.php
│   └── settings.php
│
├── routes/
│   ├── ajax.php
│   ├── rest.php
│   ├── admin.php
│   └── frontend.php
│
├── src/
│   ├── Core/
│   ├── Admin/
│   ├── Frontend/
│   ├── Ajax/
│   ├── Rest/
│   ├── Services/
│   ├── Repositories/
│   ├── Integrations/
│   ├── Contracts/
│   ├── Traits/
│   ├── Helpers/
│   ├── Events/
│   ├── Listeners/
│   ├── Middleware/
│   ├── Validation/
│   ├── Notifications/
│   ├── DTO/
│   └── Exceptions/
│
├── templates/
├── tests/
├── languages/
└── vendor/
```

------------------------------------------------------------------------

# Core Modules

## Plugin Bootstrap

Only responsible for:

-   Loading Composer
-   Defining constants
-   Booting the Application

No business logic.

------------------------------------------------------------------------

## Service Container

All services are registered here.

Examples:

-   Logger
-   Assets
-   Router
-   Settings
-   WooCommerce
-   Elementor
-   REST

Avoid global state whenever possible.

------------------------------------------------------------------------

## Hook Manager

One place to register:

-   add_action
-   add_filter

Never scatter hooks throughout the project.

------------------------------------------------------------------------

## Asset Manager

Responsibilities

-   enqueue scripts
-   enqueue styles
-   versioning
-   localization
-   conditional loading
-   cache busting

Never use inline JS or inline CSS unless WordPress requires it for a
very specific reason.

------------------------------------------------------------------------

## Configuration

Store configuration in PHP arrays.

Examples

-   API Keys
-   Feature Flags
-   Plugin Settings
-   Route Definitions

No hardcoded values.

------------------------------------------------------------------------

# Services

Each feature becomes a service.

Examples

-   BookingService
-   MembershipService
-   CheckoutService
-   PricingService
-   NotificationService

Services should contain business logic only.

------------------------------------------------------------------------

# Repository Pattern

Database queries belong here.

Examples

-   UserRepository
-   OrderRepository
-   BookingRepository

No SQL inside controllers or views.

------------------------------------------------------------------------

# DTO (Data Transfer Objects)

Move structured data between modules.

Example

BookingDTO

Contains

-   customer
-   product
-   quantity
-   total

------------------------------------------------------------------------

# Validation Layer

Validation belongs in dedicated classes.

Examples

BookingValidator

WebhookValidator

SettingsValidator

------------------------------------------------------------------------

# Event System

Instead of calling modules directly:

    Booking Created

    ↓

    Fire Event

    ↓

    Listeners execute

Listeners

-   Send Email
-   Update CRM
-   Award Points
-   Create Invoice

This keeps modules decoupled.

------------------------------------------------------------------------

# Notifications

Centralized notification system.

Supports

-   Admin Notice
-   Email
-   Slack
-   Discord
-   Webhook

------------------------------------------------------------------------

# Logging

Every module uses the same logger.

Methods

-   info()
-   warning()
-   error()
-   debug()

Possible destinations

-   error_log
-   uploads log
-   third-party services

------------------------------------------------------------------------

# REST Framework

Every endpoint extends a base controller.

Example

    POST

    /wp-json/vondev/v1/webhook

Built-in

-   nonce validation
-   permissions
-   request validation
-   response formatting
-   exception handling

------------------------------------------------------------------------

# AJAX Framework

Separate

Admin AJAX

Frontend AJAX

Shared response helper.

------------------------------------------------------------------------

# Integration Layer

Auto-detect plugins.

Supported initially

-   WooCommerce
-   Elementor
-   PMPro
-   ACF
-   Gravity Forms
-   Dokan

Never assume dependency exists.

------------------------------------------------------------------------

# Webhook Manager

Supports

-   verification
-   signatures
-   retries
-   logging
-   queueing

Future targets

-   Stripe
-   Clio
-   Zapier
-   HubSpot
-   Salesforce

------------------------------------------------------------------------

# Template Engine

Never echo large HTML.

Use

templates/

with reusable partials.

------------------------------------------------------------------------

# Settings Framework

Supports

-   Text
-   Number
-   Toggle
-   Checkbox
-   Select
-   Color
-   Media
-   API Key
-   Repeater

------------------------------------------------------------------------

# Security Checklist

Always

-   sanitize
-   validate
-   escape
-   verify nonces
-   capability checks
-   prepared SQL

------------------------------------------------------------------------

# Performance

-   Lazy load integrations
-   Conditional assets
-   Object caching
-   Transients
-   Minimize database queries

------------------------------------------------------------------------

# AI Coding Rules

This framework is intentionally structured for AI coding assistants.

Rules:

1.  Never create procedural code unless required.
2.  Keep one class per responsibility.
3.  Never place business logic in bootstrap.
4.  Never use inline JavaScript.
5.  Never hardcode URLs or paths.
6.  Use dependency injection where practical.
7.  Create reusable services.
8.  Follow existing namespaces.
9.  Follow PSR-12.
10. Prefer extending framework classes instead of duplicating code.

------------------------------------------------------------------------

# Suggested CLI Commands

``` text
make:plugin
make:service
make:repository
make:validator
make:event
make:listener
make:rest
make:ajax
make:shortcode
make:cpt
make:taxonomy
make:integration
make:widget
make:block
make:settings
```

------------------------------------------------------------------------

# Testing

Unit Tests

Integration Tests

REST Tests

AJAX Tests

WooCommerce Tests

Elementor Tests

------------------------------------------------------------------------

# CI/CD

GitHub Actions

Pipeline

-   Install Composer
-   Install npm
-   Lint PHP
-   Lint JS
-   Run PHPUnit
-   Build Assets
-   Package Release

------------------------------------------------------------------------

# Roadmap

## v2.0

-   Framework Core
-   Service Container
-   Hook Manager
-   Asset Manager
-   Logger
-   Settings

## v2.1

-   REST Framework
-   AJAX Framework
-   Webhook Manager

## v2.2

-   WooCommerce Toolkit
-   Elementor Toolkit
-   PMPro Toolkit
-   ACF Toolkit

## v2.3

-   CLI Generator
-   Documentation Generator
-   GitHub Templates

## v3.0

-   Visual Plugin Generator
-   AI Code Templates
-   AI Documentation Generator
-   AI Architecture Inspector

------------------------------------------------------------------------

# Instructions for AI Coding Assistants

When working in this project:

-   Preserve the existing folder structure.
-   Do not introduce procedural code unless WordPress requires it.
-   Reuse services before creating new ones.
-   Place database logic inside repositories.
-   Keep controllers thin.
-   Keep services focused on business logic.
-   Prefer composition over inheritance.
-   Maintain backward compatibility.
-   Follow WordPress and PSR coding standards.
-   Generate maintainable, production-ready code rather than quick
    fixes.
