# Everwell Clinic — WordPress Website Demo

A custom, code-first WordPress website for **Everwell Clinic**, a fictional healthcare brand. This portfolio project demonstrates a responsive clinic website, reusable page templates, an appointment enquiry workflow, email notifications and a WordPress admin dashboard.

> **Portfolio demonstration only:** Everwell Clinic is fictional. This project is not a real clinic, does not provide medical services and is not intended for production healthcare use. Do not submit real patient, medical or other sensitive personal information.

## Project highlights

- Custom responsive homepage and secondary pages
- Reusable WordPress shortcodes for the homepage and inner pages
- Custom CSS design system with mobile and accessibility refinements
- Appointment enquiry form with server-side validation, nonce verification, consent check and honeypot
- Private WordPress enquiry records and admin management interface
- Email notifications for new enquiries and status updates
- Basic SEO title, description and social-sharing metadata, with compatibility checks for common SEO plugins
- Performance-minded asset loading and stylesheet cache-busting

## Technology

- WordPress
- PHP
- HTML
- CSS
- WordPress hooks, shortcodes, custom post types and admin APIs

## Repository structure

```text
wp-content/
└── plugins/
    ├── everwell-clinic-website/
    │   ├── everwell-clinic-website.php
    │   ├── README.md
    │   └── assets/
    │       └── css/
    │           └── everwell-clinic.css
    └── everwell-clinic-appointments/
        └── ...
screenshots/
docs/
```

The repository contains the custom project plugins and documentation, not a complete WordPress installation.

## Local setup

1. Install a local WordPress environment (for example, Local, XAMPP or another compatible local stack).
2. Create a fresh WordPress site.
3. Copy the project plugin folders from this repository into `wp-content/plugins/`.
4. In WordPress Admin, open **Plugins** and activate both Everwell plugins:
   - Everwell Clinic Website
   - Everwell Clinic Appointments
5. Visit **Settings → Permalinks** and save once if WordPress needs its rewrite rules refreshed.
6. Open the generated Everwell pages and test the site using fictional test details only.
7. Configure outbound email only with a test mailbox if you want to demonstrate notifications.

## Plugin responsibilities

### Everwell Clinic Website

Provides the public-facing website, homepage and inner-page shortcodes, styles, page setup and basic SEO metadata.

### Everwell Clinic Appointments

Handles appointment enquiry submissions, validation, private enquiry records, notification emails and the WordPress admin workflow.

## Demo walkthrough

**[Watch the Everwell Clinic Loom walkthrough](https://www.loom.com/share/d92edfe53e0b4b1cb6fef74fe237cf55)**

The walkthrough demonstrates:

1. Homepage and responsive layout
2. About, Services, Doctors and Contact pages
3. Appointment enquiry form using fictional test data
4. Enquiry appearing in the WordPress dashboard
5. Admin status update and email notification flow

## Security and privacy notes

- Never commit `wp-config.php`, database exports, credentials, API keys, SMTP passwords, OAuth client secrets, logs, backups or real enquiry records.
- Use fictional test data only. Do not collect or store real health information in this demo.
- Keep WordPress, PHP and plugins updated in any environment used for testing.
- The enquiry workflow is a portfolio demonstration and has not been represented as compliant with healthcare privacy regulations or as production-ready clinical software.
- Before any real deployment, the project would require a separate security, privacy, accessibility, operational and legal review.

## Screenshots

See the screenshots committed in the `screenshots/` directory. Ensure screenshots contain no real names, email addresses, phone numbers, submissions, credentials or other private data.

## Author

Built as a WordPress development portfolio project by [stolencenturies](https://github.com/stolencenturies).

---

If you find an issue or have a suggestion, feel free to open a GitHub issue.
