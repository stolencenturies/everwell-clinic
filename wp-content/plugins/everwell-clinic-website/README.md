# Everwell Clinic Website (WordPress plugin)

A code-first, fictional clinic homepage for local WordPress development.

## Install

1. In WordPress Studio, open the Everwell Clinic site's folder.
2. Open `wp-content/plugins/`.
3. Copy the entire `everwell-clinic-website` folder into `plugins`.
4. In WordPress Admin, go to **Plugins → Installed Plugins**.
5. Activate **Everwell Clinic Website**.
6. Go to **Pages → Home → Edit**.
7. Remove the previous manually-created sample hero blocks from the page content.
8. Add a **Shortcode** block and enter: `[everwell_homepage]`
9. Save the page as a draft, then preview it.

## Notes

- The plugin registers the `[everwell_homepage]` shortcode.
- CSS is enqueued through WordPress's `wp_enqueue_scripts` hook.
- Navigation links point to the pages created for this demo.
- The clinic, staff names and service descriptions are fictional demonstration content.
- Replace all fictional information and verify image licensing/usage before any real-world deployment.
- Images are loaded from Unsplash image URLs and therefore require an internet connection.
- This is a portfolio starting point, not a production-ready medical website. Before production, add a real appointment workflow, privacy notices, accessibility review, security review and performance testing.
