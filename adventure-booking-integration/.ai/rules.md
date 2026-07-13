# VonDev AI Rules

- Preserve the framework architecture.
- Keep the bootstrap file free of business logic.
- Prefer services, repositories, DTOs, validators, middleware, events, and integrations over procedural code.
- Never add inline JavaScript or inline CSS unless WordPress explicitly requires it.
- Sanitize input, validate requests, escape output, verify nonces, check capabilities, and prepare SQL.
- Keep controllers thin and delegate work to services.
- Auto-detect optional integrations before using them.
