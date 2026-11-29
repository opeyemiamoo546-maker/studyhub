# SchoolPilot — Multi-school management platform

SchoolPilot is being rebuilt from the original browser-only school demonstration into a PHP/MySQL multi-tenant application. Each school has its own website identity, administrator account and private records while the platform owner manages onboarding centrally.

## Current implementation

- Premium editorial interface: DM Serif Display headings, Inter interface text, Desert Sun (#DC9750) and Dark Blue (#1E2640), responsive layout and reduced-motion support.
- PHP 8.2+ / MySQL or compatible MariaDB backend using PDO prepared statements.
- Server-side password hashing, session regeneration, CSRF tokens and role checks.
- Super Admin: create schools, create the first school administrator and manage custom-domain verification.
- Tenant resolution by verified custom domain, configured platform subdomain, or school slug query mode.
- School Admin: dynamic school identity and homepage content, student registration, class and subject setup, staff account creation, attendance, announcements and fee invoice creation.
- Tenant-scoped SQL queries for all implemented school data screens and actions.
- Audit events for key authentication and platform administration actions.
- Production schema includes academic sessions, students, staff, guardians, attendance, assessments, scores, assignments, announcements, invoices, payments and audit logs.
- PHP syntax-check workflow.

## Installation

1. Create a MySQL database and database user.
2. Copy config/config.example.php to config/config.php.
3. Set database host, database name, username and password.
4. Set app.base_url to the canonical platform URL, for example https://schoolpilot.example.com.
5. Set app.platform_domain to the root platform domain used for school subdomains.
6. Replace app.setup_key with a unique random value of at least 24 characters. Never commit config/config.php.
7. Upload the repository to a PHP 8.2+ web root with PDO MySQL enabled.
8. Open /install.php, enter the setup key and create the first Super Admin account.
9. After installation succeeds, delete install.php from the server.
10. Sign in at /index.php?page=login and create your first school from Schools.

The installer stops if it detects an existing schools table. Back up your database before any schema changes.

## School websites and domains

- Platform subdomain: configure wildcard DNS (*.schoolpilot.example.com) to point to the application and set platform_domain in config. A school slug such as bright-future resolves to bright-future.schoolpilot.example.com.
- School slug mode: the platform can resolve ?school=bright-future on the main domain. This is useful for local development and shared hosting without wildcard DNS.
- Custom domain: add the domain in Super Admin → Domains. Publish the exact TXT record displayed by SchoolPilot at _schoolpilot-verification.yourdomain.tld. Once DNS is visible, use Verify DNS. The domain is not routed to a school before verification. Configure the domain's A/AAAA or CNAME record and HTTPS certificate at the hosting/DNS provider as well.

Changing a school's display name updates the website and portal labels from the database. It does not automatically rename a domain or the immutable school slug.

## Tenant isolation and security

Every school-owned table includes a school_id. Application queries derive the active school from the authenticated session and resolved host/slug; browser-supplied school IDs are not accepted as authority. Student class IDs and invoice student IDs are checked against the active school before writes. Staff roles are restricted from school-administration screens.

This is a solid starting security boundary, not a substitute for a professional production security review. Before onboarding real schools, add automated tenant-escape tests, rate limiting, password reset and email verification, MFA for privileged users, backup/restore drills, secure file uploads, stricter role-permission policies and monitoring. Use HTTPS everywhere.

## Current module status

The backend foundations and first operational modules are in place, but this is not yet a finished, production-certified school ERP.
- Students, classes, subjects, staff accounts, attendance, announcements, school identity (including validated school-logo uploads), assessment creation, score entry, result publishing and fee invoice records have working create/read workflows.
- Fee invoice records are not payment collection. Paystack checkout, signed webhook verification and reconciliation still need to be integrated before accepting money.
- Assessment creation, score entry and publishing are implemented. Result approval stages, printable report cards, grade scales and CBT authoring/exam delivery still need their application workflows.
- Teacher/student/parent personal dashboards are role-isolated placeholders until their own data workflows are completed.
- Guardian management, library, transport, hostel, inventory, payroll, messaging, notifications and admissions application workflows remain future modules.
- School logo upload is enabled with MIME and size checks. Student document uploads and other file workflows are not yet enabled.
- Domain verification is implemented, but DNS routing and TLS certificates must be configured with the hosting provider.

Do not enter real student data until the remaining workflows, security checks and backups have been completed.

## Deployment notes

A normal shared PHP host can run the PHP/MySQL application if it supports PHP 8.2+, PDO MySQL, sessions, password_hash, random_bytes and DNS TXT lookups. Wildcard subdomains, custom domains, SSL certificates and scheduled tasks depend on the hosting provider. For a large multi-school deployment, use a VPS or managed cloud host with backups, monitoring and a supported email service.

## Structure

- index.php — application entry point
- platform.php — tenant-aware application routes and first operational workflows
- app/ — bootstrap, auth, tenant resolver, helpers and layout
- config/config.example.php — safe configuration template
- database/production-schema.sql — multi-tenant MySQL schema
- install.php — first-time schema and Super Admin installer
- assets/css/platform.css — premium responsive platform UI
- assets/js/platform.js — progressive-enhancement interactions




