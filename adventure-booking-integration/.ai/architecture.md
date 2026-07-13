# VonDev Architecture

The framework is organized around a minimal WordPress bootstrap, a plugin coordinator, centralized hooks, configuration files, service classes, REST/AJAX controllers, middleware, events, notifications, scheduler jobs, repositories, DTOs, validators, templates, and optional integrations.

Business logic belongs in `src/Services`. Database logic belongs in `src/Repositories`. Request checks belong in `src/Middleware` and `src/Validation`. Optional plugin-specific behavior belongs in `src/Integrations`.
