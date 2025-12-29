Overview
--------

This repository contains the requirements and plan for the Litehouse Builders Employee Portal. The objective is to build a modern, responsive Progressive Web App (PWA) that allows Litehouse Builders employees to sign in using Entra ID (Office 365) SSO and access HR-related functionality.

Requirements
------------

- SSO Authentication: Only Litehouse Builders employees may sign in. Authentication must verify the Azure AD Tenant ID and the employee email domain (for defense-in-depth). Use MSAL or Laravel Socialite with Microsoft provider for Entra ID SSO. Role and group checks (via token claims or Microsoft Graph) should be supported for admin/manager roles.
- Employee Portal features:
	- Update mailing address
	- Retrieve prior paycheck stubs (parsed fields in DB + original PDF available for download/view)
	- Request vacation time which follows an approval workflow requiring Direct Manager, Office Manager, and optionally the CEO
	- Display Yearly Salary, open loans/deductions to date, and 401k allocation (Traditional and ROTH)
- Data sources and storage:
	- The existing payroll/HR data may be provided via SQL Server feeds; this will be ingested and normalized into the application MySQL database (or synchronized as required)
	- An upload manager must accept XLSX and CSV datasets and paystub PDFs for ingestion
	- Store parsed paystub fields (gross, net, taxes, deductions, payroll ID, date) in DB and store original PDF in secure object storage
- Tech stack:
	- Backend: Laravel 11.* (PHP)
	- Frontend: React for main Employee Portal (PWA) and Vue for admin/manager components, per requirements
	- Database: MySQL for application data
	- CI: GitHub Actions with self-hosted runners (recommended) for build/test/deploy
	- Hosting: Self-hosted infrastructure (NO DOCKER -- using WAMPSERVER)
- Compliance & Security:
	- Encryption in transit (TLS) and at rest for DB and object storage
	- Audit logging for authentication, profile changes, uploads, and approval actions
	- Retention and purge policies with secure deletion workflow
	- RBAC and least privilege; data masking and encryption for sensitive PII (SSNs, tax IDs)
	- Backups and tested restore procedures
	- Vulnerability scanning and dependabot/Snyk integration

Project Plan & Deliverables
--------------------------

Phase 1 — Architecture & Scaffolding
- Produce a short architecture doc (components, data flow, auth, storage, compliance controls)
- Scaffold repository skeleton with these directories: `backend-laravel/`, `frontend-react/`, `admin-vue/`, `packages/common/`, `infrastructure/`, and `.github/workflows/`

Phase 2 — Backend & Data
- Implement Laravel backend scaffolding, database migrations, API endpoints, and SSO integration with Entra ID
- Implement upload manager for XLSX/CSV and paystub PDF ingestion+parsing

Phase 3 — Frontend & PWA
- Build React PWA employee portal (responsive, minimalist UI) and Vue admin components
- Implement display of parsed paystub data and PDF viewer/download

Phase 4 — Workflow & Approvals
- Implement vacation request workflow and configurable approval matrix (direct manager, office manager, CEO optional) and audit trail

Phase 5 — Security, Testing, & Compliance
- Add CI checks, unit/integration/E2E tests, vulnerability scanning, audit logging, retention policies, backups, and deployment guides

Notes / Clarifications
-----------------------
- Authentication enforcement: both Tenant ID and email domain will be validated. Optionally, group membership via Microsoft Graph can enforce roles.
- Data source sync strategy: SQL Server can remain source-of-truth with a scheduled sync into MySQL, or we can centralize to MySQL based on migration planning.
- Hosting: This plan is designed for self-hosted deployment (NO DOCKER -- using WAMPSERVER). For object storage, choose a secure on-prem storage solution (NFS, S3-compatible, or Azure Blob if accessible).

If you approve this plan I will proceed to scaffold the repository with a GitHub Actions CI workflow suited for self-hosted runners, add an initial `ARCHITECTURE.md`, create starter READMEs for each component