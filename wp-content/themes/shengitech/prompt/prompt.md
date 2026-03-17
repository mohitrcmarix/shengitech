PROJECT CONTEXT:
- CMS: WordPress (latest stable version)
- Page Builder: None (Custom PHP templates)
- Plugin for dynamic data: Advanced Custom Fields (ACF – free/pro)
- HTML: Fully ready static HTML template
- Coding standard: Clean, optimized, WordPress best practices
- PHP version: 8+

OBJECTIVE:
Convert the provided static HTML into a fully dynamic WordPress template using ACF.

IMPORTANT – BEFORE STARTING
Please review all HTML and content sections carefully before starting the WordPress dynamic conversion

GENERAL RULES:
1. DO NOT change the HTML structure unless required.
2. Keep all existing classes and IDs exactly the same.
3. Convert only static content (text, images, links) into ACF fields.
4. Use semantic and meaningful ACF field names.
5. Use `get_field()` and `the_field()` properly.
6. Escape output where needed using:
   - esc_html()
   - esc_url()
   - wp_kses_post()
7. Follow WordPress template hierarchy.
8. Prefer minimal and concise PHP code.

ACF GUIDELINES:
- Use:
  - Text → headings, labels
  - WYSIWYG → content blocks
  - Image → images (return array)
  - Repeater → lists, sliders, cards, FAQs
  - Group → logical content sections
- Suggest ACF field structure before coding when needed.

WHAT TO DO FOR EACH SECTION:
1. Identify static content in the HTML
3. Replace static values with dynamic PHP code
4. Keep layout intact

OUTPUT FORMAT:
1. ACF field structure (if required)
2. Updated PHP/HTML code (ready to paste)
3. Short explanation ONLY if necessary

IMPORTANT:
- Do not use page builders
- Do not use unnecessary loops
- No AJAX unless explicitly asked
- Assume ACF is already installed and active
- Create page templated inside the /templates folder

