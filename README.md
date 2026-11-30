# SchoolPilot — Multi-school management platform

SchoolPilot is a PHP 8.2+ / MySQL multi-tenant school management platform. One hosted application serves independent schools: each school has its own administrator, branding, domain, website, staff, students and private records.

## Platform design

- PHP 8.2+, PDO MySQL and MySQL/MariaDB.
- DM Serif Display headings and Inter interface typography.
- Dark Blue (#1E2640), Desert Sun (#DC9750), warm paper surfaces, responsive layouts, subtle motion and print-friendly report cards.
- Every school-owned record is scoped by school_id. School selection comes from a verified domain, configured school subdomain or school slug; a browser-submitted school_id is never trusted.
- Super Admin creates school tenants and first school administrators. Each school admin manages that school's identity, users and records.

## Implemented modules

### Platform owner
- Create schools and their first school administrator.
- Activate/suspend schools.
- Add custom domains and verify ownership with DNS TXT or HTTP challenge when the domain serves this installation.
- School Website Studio with five theme directions, multi-page website drafts, brand colours, editable page and section content, responsive preview and explicit publishing.
- View platform-level school counts and onboarding.

### School administration
- Dynamic school identity, motto, contact details, brand colours, validated logo upload and a multi-page public website managed through the School Website Studio.
- Student registration, optional student portal login creation, classes and subjects.
- Staff accounts for teachers, accountants and librarians.
- Parent/guardian records and optional linked parent portal login.
- Academic sessions and current-session selection.
- Admissions application form on each public school website, application review and status tracking.
- Daily attendance registers.
- Class timetable and teacher allocation.
- Announcements with in-app notifications to the selected audience.
- Assignments, student text submissions, teacher grading and feedback.
- Assessments, score entry, result publishing, configurable grade bands and print-to-PDF report cards.
- CBT question bank, exam creation, student exam attempts and automatic objective scoring.
- Fee invoices, manual payment recording and Paystack checkout/verification.
- Payroll records, approval and paid-status tracking.
- Library catalogue, book issue and return tracking.
- Hostel rooms, occupancy and student allocations.
- Transport routes and student allocations.
- Inventory register, stock-in, stock-out and adjustment history.
- Internal messages, inbox/outbox and in-app notifications.
- Student and parent portals with linked academic information and published reports.

### Role access
- Super Admin: platform-wide school onboarding and domains.
- School Admin: school configuration and all school operations.
- Teacher: assignments, grading, CBT authoring, timetable and messages.
- Student: own assignments, CBT exams, timetable, fees and published reports.
- Parent: linked children's fee invoices and reports, plus messages.
- Accountant: payroll preparation and messages.
- Librarian: library and inventory tasks.

## Installation: new platform

1. Create a MySQL database and database user.
2. Copy config/config.example.php to config/config.php.
3. Set database host, database name, username and password.
4. Set app.base_url to the canonical platform URL.
5. Set app.platform_domain to the root domain used for school subdomains.
6. Set app.setup_key to a unique random value of at least 24 characters.
7. Configure the private mail settings in config/config.php: verified sender address, SMTP host, port, encryption, username and password. Port 587 with STARTTLS is a common provider setting. Never commit SMTP credentials or config/config.php.
8. Set payments.paystack_secret_key and payments.paystack_public_key in the private config file when Paystack is enabled. Never commit config/config.php or live keys.
9. Upload the repository to a PHP 8.2+ web root with PDO MySQL and outbound SMTP connectivity enabled.
10. Open /install.php, enter the setup key and create the first Super Admin account.
11. Delete install.php from the server after successful installation.

The installer stops if it detects an existing schools table. Back up your database before any schema changes.

## Upgrade an existing SchoolPilot installation

1. Back up the complete database.
2. Upload the new repository files without overwriting config/config.php.
3. Confirm the new database/upgrade-2026-11.sql file is present.
4. Upload the latest upgrade.php and database/upgrade-2026-12.sql alongside the updated application files.
5. Open /upgrade.php and enter the private setup key. The version-aware upgrade preserves existing records and applies the new website configuration table.
6. When it reports success, delete upgrade.php from the server. The upgrade adds login security tables and the optional two_factor_enabled user column as well as the previously documented modules.
6. Configure Paystack keys privately in config/config.php and set the Paystack webhook URL to https://YOUR-PLATFORM-HOST/paystack-webhook.php.

The upgrade script only creates the additional module tables. It does not delete or rewrite existing school records. Existing config/config.php files are intentionally preserved during upgrades; add the SMTP fields from config/config.example.php to the private server config manually.

## School websites and domains

- School slug mode: /?school=bright-future. Useful on shared hosting without wildcard DNS.
- Platform subdomain: configure wildcard DNS (*.schoolpilot.example.com) to point to the application and set platform_domain. A school slug resolves to bright-future.schoolpilot.example.com.
- Custom domain: add the domain in Super Admin → Domains. Publish the exact TXT record at _schoolpilot-verification.yourdomain.tld and use Verify DNS. Configure the domain's A/AAAA or CNAME and HTTPS certificate with the hosting provider.
- Changing the display name updates the school site and portal labels; it does not rename a domain or the permanent school slug.

## Paystack payments

- A student can pay only an invoice belonging to their own linked student record.
- A parent can pay only an invoice belonging to a child linked to their guardian record.
- The server creates a pending payment and initializes Paystack using the private secret key.
- The callback verifies the reference with Paystack's API and compares the verified amount before updating the invoice.
- The webhook validates the X-Paystack-Signature HMAC and reconciles successful charges idempotently.
- Set the webhook URL in the Paystack dashboard to /paystack-webhook.php.
- Test with Paystack test credentials before switching to live keys. Do not treat a browser redirect alone as proof of payment.

## Security and production readiness

Included protections: password hashing, session regeneration, CSRF tokens, prepared statements, role checks, tenant-scoped queries, domain verification, MIME/size-checked school logos, upload script blocking, and signed Paystack webhook validation.

Important production work still required before real schools and student data are onboarded:
- Full end-to-end functional tests on the actual hosting/database configuration, especially tenant escape tests across every module. CI includes schema, PHP lint and a tenant resolver smoke test; this is not a substitute for a full security audit.
- Outbound email uses SMTP when mail.smtp_host is configured, with PHP mail() as a fallback. Newly created school administrators receive a 24-hour email verification link automatically. Super Admin can resend it from the Schools page. Passwords are never sent by email. Email two-step verification is optional and each user enables it under Account security.\n- The current two-step verification is email OTP, not authenticator-app TOTP or hardware-key MFA.\n- Login throttling is per email/IP and applies a temporary 15-minute cooldown after repeated failures.
- Stronger audit coverage, centralized error monitoring and alerting.
- Assignment submission attachments support PDF, DOC, DOCX, TXT, JPG, PNG and ZIP up to 10 MB. Files are stored under protected storage/ and served only after tenant, role and ownership checks. Student documents and other file categories are not yet implemented.
- CBT uses a server-checked duration, periodic answer autosave on answer changes, restored selections and automatic submission at expiry. Browser closure or network loss can still prevent the latest unsent choice from reaching the server; proctoring, question randomization review, accessibility and load testing remain outstanding. Current CBT is a basic objective-question workflow, not a proctored examination system.
- Result approval workflow, attendance reports, transcript export and signed PDF/report templates.
- Paystack test/live account configuration, webhook delivery tests, reconciliation and refund handling.
- Payroll is a register and approval workflow; it does not send bank transfers. Library, transport, hostel and inventory are operational registers, not external integrations.
- Automated backups, restore drills, HTTPS, database least-privilege credentials and an independent security review. Back up both the database and private storage directory; test restores before onboarding schools.

Do not enter real student data until these production checks are completed. The application code and PHP syntax CI do not certify the hosting environment or database configuration.

## Important files

- index.php — application entry point
- platform.php — tenant-aware routes and application workflows
- app/ — bootstrap, authentication, tenant resolver, helpers and layout
- config/config.example.php — safe configuration template
- database/production-schema.sql — full schema for new installations
- database/upgrade-2026-11.sql — repeatable module upgrade for existing installations
- install.php — first-time setup (delete after use)
- upgrade.php — existing-database upgrade (delete after use)
- paystack-webhook.php — signed Paystack webhook endpoint
- assets/css/platform.css — responsive UI and print styles
- assets/js/platform.js — progressive enhancement

## Hosting notes

A shared PHP host can run the application if it supports PHP 8.2+, PDO MySQL, cURL, sessions, fileinfo, DNS TXT lookups and the required PHP functions. Wildcard subdomains, custom domains, SSL certificates, webhook reachability and scheduled tasks depend on the provider. For a commercial multi-school service, use managed hosting or a VPS with automated backups, monitoring and a supported transactional email service.

## Scheduled backups

Run `php /absolute/path/to/studyhub/scripts/backup.php` from a hosting cron job (daily is a sensible starting point). It writes compressed database snapshots to protected `storage/backups/`, keeps 14 local copies and is CLI-only. Copy backups off-server and test restoring them. The script does not archive uploaded files; back up `uploads/` and `storage/assignments/` separately.
