# Uiflow — Final

**TTTM2113 Web Development · Coursework**

Uiflow is an ordering-system application for managing products, customers, staff, orders and invoices. This final course stage brings together the earlier interface and MVC exercises and adds account-based access and administration features.

![Uiflow logo](images/uiflow-logo-black.png)

## Highlights

- PHP MVC application backed by a MySQL schema
- Product records and product image uploads
- Customer, staff, order and order-detail modules
- Invoice workflow
- Staff login sessions and administrator / normal-staff access rules
- A configuration example that keeps environment-specific credentials out of version control

## Architecture

```text
Browser UI → index.php / access checks
                    ├── Controllers → Models → MySQL
                    └── Views → HTML / JavaScript
```

## Run locally

1. Use PHP with PDO MySQL and Apache rewrite support.
2. Create a dedicated **local** MySQL database and review/import [schema.sql](schema.sql).
3. Copy [config.example.php](config.example.php) to a local configuration file named `config.php`; supply your own local connection and other required settings.
4. Check the local base URL, routing, database test data and authentication configuration before opening the site.

Do not commit real credentials, use live accounts or run experimental tests against the shared course database. This is an educational application; repository browsing is not security certification or a claim of production readiness.

## Development history

[PT1 — Interface](https://github.com/Yao-aiden/pt1) · [PT2 — MVC](https://github.com/Yao-aiden/pt2) · [PT3 — Feedback and validation](https://github.com/Yao-aiden/pt3)
