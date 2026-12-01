# Contributing to AeroOps

Thanks for your interest. AeroOps is intended for local ground handling operations and should remain practical to deploy and maintain.

## Before contributing
- Open an issue describing the operational problem and proposed change.
- Do not include real passenger names, PNRs, staff personal data, credentials, or non-public airport information.
- Use synthetic flight numbers and sample data.

## Code guidelines
- PHP 8.1+; no mandatory Composer dependency.
- Use prepared SQL statements and validate all input server-side.
- Escape HTML output.
- Keep controllers thin and business rules in services/models.
- Include migration/schema updates and update docs when changing data structures.

## Pull requests
Describe the problem, solution, manual test steps, and any security implications.
