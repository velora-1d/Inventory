## 2026-12-14 — Bilingual documentation and feature previews

- Added matching Indonesian/English README files with language links and the owner logo.
- Added three browser captures of actual feature screens with route, revision and SHA-256 evidence.
- Updated verification notes; production integrations and prior QA/legal status remain unverified.

# Changelog

## Unreleased - 2026-12-13

- Add a local UI preview, a manifest-based stack diagram, asset sources, and verification evidence to the commercial README.
- Keep deployment, ZIP packaging, remote push, and final commercial terms pending.

All notable changes to **Velora Inventory** are documented in this file.

## [1.0.0] - 2026-12-13

### Security
- **Warehouse Isolation Hardening**: Added `EnforcesWarehouseIsolation` trait and enforced warehouse ownership checks across `StockInController`, `StockOutController`, `StockOpnameController`, `StockReturnController`, and `StockTransferController` (`store`, `show`, `update`, `destroy`, `confirm`, `unconfirm`) as well as scoping `$stocks` queries on transaction pages.
- **Log Viewer Protection**: Enabled `require_auth_in_production` in `config/log-viewer.php` and restricted `LogViewer::auth` to `Admin` / `super-admin` roles in `AppServiceProvider`.
- **Diagnostic Endpoint Hardening**: Restricted `/settings/user/test-db` and `/settings/user/test-s3` to `Admin` / `super-admin` roles and sanitized error responses outside `local`/`testing` environments.
- **Environment Template Sanitization**: Replaced internal URL in `.env.example` with `http://localhost:8000`.
- **Preserved Prior Security Patches**:
  - `bfa3802`: Enforced `update` permissions on `PATCH` routes in `routes/web.php`.
  - `95e66e1`: Restricted `InventoryMasterSeeder` to `local`/`testing` environments on empty databases and replaced hardcoded demo passwords with `INVENTORY_DEMO_PASSWORD` (min 16 chars).
  - `9f44956`: Protected built-in roles (`super-admin`, `admin`, `staff`, `staff gudang`) case-insensitively in `RoleController`.

### Documentation & Licensing
- Added `COMMERCIAL-LICENSE.md`, `THIRD-PARTY-NOTICES.md`, `VERSION` (`1.0.0`), and `CHANGELOG.md`.
- Updated `README.md` with accurate tech stack versions (Laravel 13, PHP 8.3+, Vue 3, Inertia.js 2, Tailwind CSS 4), security/seeding instructions, and Velora ID commercial contact details.

### Testing
- Added `tests/Feature/WarehouseIsolationAndPermissionTest.php` covering warehouse isolation, `PATCH` route RBAC, built-in role protection, diagnostic endpoint authorization, and demo seeder password enforcement.
