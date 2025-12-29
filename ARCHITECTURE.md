# Litehouse Builders Employee Portal — Architecture

## Components
- **Backend (Laravel 11)**: REST APIs, auth integration with Entra ID, workflow engine for approvals, ingestion jobs, storage adapters.
- **Frontend PWA (React)**: Employee-facing UI for paystubs, vacation requests, profile updates; offline-capable shell; MSAL client for SSO.
- **Admin UI (Vue)**: Manager/HR console for approvals, uploads, data corrections, and role assignments.
- **Shared Package (`packages/common`)**: Reusable TypeScript utilities, UI tokens, API client, and validation schemas shared by React/Vue apps.
- **Infrastructure**: WAMP-hosted PHP backend, MySQL DB, object storage (NFS/S3-compatible/Azure Blob) for paystub PDFs; GitHub Actions CI targeting self-hosted runner.

## Authentication & Authorization
- **Entra ID SSO** via MSAL (frontend) and Laravel Socialite Microsoft provider (backend callback) with required Tenant ID + email domain checks.
- **RBAC**: Roles sourced from Entra group claims or DB roles; middleware gates API access (`auth` + role middleware). Manager/CEO approvals enforced server-side.
- **Session strategy**: Server-side sessions for web; bearer tokens (JWT/session cookies) for API; HTTPS-only cookies; CSRF on web routes.

## Data Flow
- **Ingestion**: XLSX/CSV uploads -> queued jobs parse/validate -> normalized tables (employees, paystubs, loans, allocations). Paystub PDFs stored in object storage with DB pointer.
- **Vacation Workflow**: Request -> approvals created for Direct Manager, Office Manager, optional CEO -> actions update request status -> audit trail recorded.
- **Payroll Data Sync**: Optional SQL Server feed pulls into MySQL on schedule; idempotent upserts keyed by external IDs.

## Storage & Security
- **At rest**: DB encryption for sensitive fields (SSN/Tax IDs); storage encryption for PDFs; secrets in env vars.
- **In transit**: TLS everywhere; enforce HSTS; CORS restricted to allowed origins.
- **Audit Logging**: Auth events, profile changes, uploads, approval actions persisted with actor, timestamp, request IDs.
- **Backups/Retention**: Automated DB + storage backups; retention policies; secure deletion workflow for expired data.

## Testing & CI
- **Backend**: PHPUnit feature/unit tests; static analysis (phpstan), coding standards (pint). CI job on self-hosted runner.
- **Frontend**: React/Vue unit tests (Jest/Vitest), lint (ESLint), type-check (TypeScript), E2E (Playwright) later.

## Future Enhancements
- Add configurable approval matrix per department.
- Notifications (email/Teams) on approval status changes.
- Data masking in UI for sensitive PII.
