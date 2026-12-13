<p align="center">
  <img src="docs/assets/velora-logo.jpg" alt="Velora ID" width="180" />
</p>

[Bahasa Indonesia](README.md) | [English](README.en.md)

# Velora Inventory Warehouse

## Overview

Manage inventory, warehouse locations, and stock movements.

Velora ID, Your Digital Solution Partner. Bandung, Indonesia.

## Features

- Dashboard, products, categories, units, and suppliers

- Stock receipts/issues and warehouse transfers

- Stocktakes, returns, and stock ledger

- Inventory valuation, low-stock reports, and warehouse access controls

## Application previews

These screenshots show the running application with local demo data or sample content bundled in the repository. They do not verify live payment, messaging, AI, or production integrations.

### Dashboard / homepage

![Velora Inventory Warehouse: Dashboard / homepage](docs/assets/overview.png)

### Main feature

![Velora Inventory Warehouse: Main feature](docs/assets/feature-main.png)

### Results / data management

![Velora Inventory Warehouse: Results / data management](docs/assets/feature-result.png)

[Verification notes](docs/VERIFICATION.md) · [Asset sources](docs/ASSET-SOURCES.md)

## Tech stack

![Velora Inventory Warehouse: stack](docs/assets/stack-diagram.png)

| Component | Manifest version/range |
|---|---|
| `vue` | `^3.4.0` |
| `typescript` | `^5.6.3` |
| `tailwindcss` | `^4.3.2` |
| `vite` | `^8.0.0` |
| `php` | `^8.3` |
| `laravel/framework` | `^13.8` |
| `inertiajs/inertia-laravel` | `^2.0` |

## System requirements

Use Node.js and a package manager compatible with package.json and the lockfile. The local preview environment used Node.js 26.15.0; dependency failures remain documented rather than treated as compatibility guarantees.

- PHP ^8.3; Composer 2; PDO driver matching the configured database. Enable the extensions required by composer.lock. The preview host used PHP 8.5.13.

- A separate development/test database and local storage; configure external services only for the features you use.

## Installation

```bash
composer install
npm ci
cp .env.example .env
php artisan key:generate
```

## Environment

Review the complete .env.example before starting. Keep credentials out of Git and use a dedicated test database. Key settings include:

- `APP_KEY`

- `APP_URL`

- `DB_CONNECTION`

- `DB_HOST`

- `DB_PORT`

- `DB_DATABASE`

- `DB_USERNAME`

- `DB_PASSWORD`

- `FILESYSTEM_DISK`

Optional storage, messaging, payment, and AI settings are described in the template. Enable only the integrations needed for your deployment.

## Database setup

The demo seeder requires an empty database, a local/testing environment, and an INVENTORY_DEMO_PASSWORD meeting its requirements. It uses MySQL/MariaDB-specific statements; do not assume PostgreSQL portability.

```bash
php artisan migrate
```

Create demo users through the supported signup/seeder/provisioning flow and verify their roles. Never use production records for screenshots or run a reset/fresh seeder against a populated production database.

## Running the application

```bash
php artisan serve
# In another terminal
npm run dev
```

Use the local address printed by the development server. Sign in with an account created in your test environment to view protected screens.

## Testing and verification

```bash
php artisan test
npm run lint
npm run build
```

The commands above are available checks, not a claim that every check passed. Use an isolated test database. Actual preview results, runtime blockers, and checks performed in this session are recorded in the verification notes.

## Deployment

Build frontend assets, serve the application from public/, and configure HTTPS, APP_ENV=production, APP_DEBUG=false, a unique application key, database access, storage, and workers where required. Apply reviewed migrations through a backed-up release procedure.

## Troubleshooting

- Database driver missing: match the installed extension/driver to the connection configuration and test environment.

- Missing table/column: check migration consistency with the current schema on an empty demo database.

- Login loads but the dashboard fails: check the account, roles, session, tenant configuration, and database access.

- Images or CSS fail to load: check the build, public/storage, asset sources, and CDN connectivity.

## License and attribution

[COMMERCIAL-LICENSE.md](COMMERCIAL-LICENSE.md) contains draft commercial terms with status PENDING OWNER APPROVAL. Preserve applicable open-source licenses and the notices in [THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md).

Third-party product names and logos remain the property of their owners. Commercial pricing and marketing approval remain pending; documentation is not a legal or security certification.

## Support

Velora ID, Bandung, Indonesia.

- Website: https://ve-lora.my.id

- GitHub: https://github.com/velora-1d

- WhatsApp: https://wa.me/6285117776596

- Email: velora648@gmail.com
