# Architecture

AeroOps starts as a small PHP modular monolith to keep installation straightforward for local operators and shared-hosting environments.

## Request flow

`public/index.php` -> lightweight autoloader/router -> controller -> model/service -> PDO database -> PHP view.

## Core domains

- **Station:** operational boundary and timezone.
- **Flight:** arrival/departure movement and operational timestamps.
- **Ground task:** a unit of turnaround/handling work linked optionally to a flight, staff member, and vehicle.
- **Resources:** staff and vehicles belonging to a station.
- **Audit log:** append-only record of important changes (write workflows will populate this in the next milestone).

## Multi-station design

Every operational record carries `station_id`. All future list, detail, update, and delete queries must enforce the active user's station permissions. A station filter in the UI is not a security boundary.

## Time handling

Persist timestamps consistently in UTC. Convert to the station timezone for display and input. The initial dashboard uses the configured application timezone; station-specific conversion is planned.

## Security baseline

Authentication, authorization, CSRF protection, input validation, and audit logging are required before production use. The current scaffold is an early development preview and must not be used with live operational or personal data.
