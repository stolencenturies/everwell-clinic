# Everwell Clinic Website Plugin

This custom plugin provides the public-facing website for the fictional Everwell Clinic portfolio demo.

## Features

- Homepage shortcode: `[everwell_homepage]`
- Reusable inner-page shortcode: `[everwell_page page="about"]`
- Sample page variants: `about`, `services`, `doctors`, `contact`, `appointments`
- Responsive stylesheet at `assets/css/everwell-clinic.css`
- Automatic creation of missing demo pages on activation
- Basic document title, meta description and social metadata when a supported SEO plugin is not active
- Conditional stylesheet loading and file-modification cache versioning

## Installation

1. Copy this folder into `wp-content/plugins/`.
2. Activate **Everwell Clinic Website** in WordPress Admin → Plugins.
3. The plugin creates any missing demo pages. Existing page content is not overwritten.
4. Visit the generated pages and verify the theme and permalink settings.

## Notes

This plugin is part of a fictional portfolio demonstration. Replace all sample content and imagery with properly licensed, verified material before any real-world use. It is not a medical service or production healthcare platform.
