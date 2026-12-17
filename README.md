<p align="center">
    <img alt="Efficient CRM" height="80" src="packages/Webkul/Admin/src/Resources/assets/images/logo.svg">
</p>

# Efficient CRM

Efficient CRM is a customer relationship management system by **Efficient ERP Limited**, Bangladesh.
It helps sales teams track leads, contacts, organizations, deals, quotes, emails and activities in one place.

Website: [efficienterp.com](https://efficienterp.com)

## Features

- Leads in a drag-and-drop pipeline (Kanban) or a table, with stages and win/loss tracking
- Persons and organizations (contacts) with full history
- Quotes with products, tax and discount, printable as PDF
- Activities: calls, meetings, lunches, notes and files, with calendar view
- Built-in email inbox linked to leads and contacts
- Web forms to capture leads from your website
- Workflow automation and webhooks
- Roles, permissions and data scope per user
- Custom attributes on leads, contacts, products and quotes
- Data import and export, REST API
- Multi-language, dark mode, mobile friendly

## Requirements

- **Server**: Apache 2 or NGINX
- **RAM**: 3 GB or higher
- **PHP**: 8.3 or higher
- **Composer**: 2.5 or higher
- **MySQL**: 8.0.32 or higher, or **MariaDB** 11.4 LTS or higher

## Installation

```
git clone https://github.com/efficienterp-bd/efficient-crm.git
cd efficient-crm
composer install --no-dev
cp .env.example .env
```

Set `APP_URL`, the database and the mail settings in `.env`, then run:

```
php artisan krayin-crm:install
```

The command keeps its original name so that upstream updates merge cleanly.

On a local machine:

```
php artisan route:clear
php artisan serve
```

Log in at `http(s)://your-domain/admin/login`. The installer asks you to create the admin account.

## Credits and license

Efficient CRM is based on [Krayin CRM](https://github.com/krayin/laravel-crm) by Webkul,
released under the MIT License. Efficient CRM is also released under the MIT License.
The original copyright notice is kept in [LICENSE](LICENSE), as the MIT License requires.

Code namespaces (`Webkul\...`), artisan command names and translation keys are left as they
are upstream, so that fixes from Krayin CRM can be merged into this fork.
