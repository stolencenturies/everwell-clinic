# Everwell Clinic Appointments Plugin

This custom plugin provides the enquiry-handling workflow for the fictional Everwell Clinic WordPress portfolio demo.

## Intended responsibilities

- Handle the public appointment enquiry form submission.
- Validate and sanitize submitted fields.
- Verify the WordPress nonce and consent requirement.
- Apply a honeypot check to reduce automated spam.
- Store enquiries as private WordPress records.
- Send acknowledgement and administrative notification emails.
- Provide an admin workflow for reviewing enquiries and updating their status.

## Installation

1. Copy this folder into `wp-content/plugins/`.
2. Activate **Everwell Clinic Appointments** in WordPress Admin → Plugins.
3. Test the workflow using fictional data and a dedicated test mailbox.

## Privacy and security

Do not use this demonstration to collect real patient details, medical information or other sensitive personal data. Configure email only with test accounts. Review the plugin's source, permissions, privacy requirements and security posture independently before any real deployment. This project is not represented as healthcare-compliant or production-ready.
