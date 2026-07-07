# VonDev Examples

## Integration Pattern

Create a class in `src/Integrations`, extend `AbstractIntegration`, implement dependency detection in `is_available()`, and register hooks inside `register()`.

## REST Pattern

Create a controller in `src/Rest`, extend `RestController`, register routes in `register_routes()`, and return responses with `success()` or `error()`.

## CLI Pattern

Use `wp vondev make:service BookingService` to scaffold a service. Replace `service` with `repository`, `validator`, `event`, `listener`, `middleware`, `rest`, `ajax`, `integration`, `shortcode`, `cpt`, `taxonomy`, or `widget`.

## Plugin Generator Pattern

Use `php bin/vondev make:plugin "Booking Engine"` from the VS Code terminal to create a new plugin copy without WordPress. Use `wp vondev make:plugin "Booking Engine"` only when the framework is installed and active in WordPress. The generator replaces the namespace, constants, text domain, handles, REST namespace, AJAX actions, package names, and metadata so multiple generated plugins can run together without collisions.
