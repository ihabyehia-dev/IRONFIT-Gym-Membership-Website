# IRONFIT Premium Edition - Quality Checks

- PHP source files: all passed `php -l` static syntax checks.
- JavaScript: passed `node --check` syntax check.
- SVG assets: all parsed successfully.
- Locally packaged gym image assets: validated.
- Responsive home page: visually rendered at 1440 px desktop, 820 px tablet and 390 px mobile.
- Browser rendering: no horizontal overflow, no broken images in the visual preview.
- Note: The homepage preview uses representative sample data solely for visual testing.
- **Not yet tested:** full MySQL-backed login, membership, booking, and admin workflows on XAMPP. Run `docs/TEST_CASES.md` before submitting.

## Where the photographs come from

The photo-style images were cropped from an original AI-generated IRONFIT
visual concept made specifically for this student project. They are
illustrative fictional imagery; they do not depict real gym facilities
or real trainers. No stock watermarks or third-party site images are used.

## Instructor requirements

The project uses HTML, CSS, vanilla JavaScript, PHP, and MySQL, with
responsive public/admin pages, registration/login sessions, data-driven
categories and classes, form validation, search, contact messages, and
a SQL import script. The optional REST integration is intentionally unused.
