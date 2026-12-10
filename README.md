# QuickPOS: Landing Page

A responsive, PHP-powered marketing landing page for **QuickPOS**, a fictional Point of Sale (POS) product.
Built for the CS4002 *Fundamentals of Software Project Management* semester project (FAST-NUCES CFD, Fall 2026).

| | |
|---|---|
| **Group ID** | `<GROUP-ID>` |
| **Member 1** | Hadia Javed (22F-3354), GitHub [@hadiajaved](https://github.com/hadiajaved) |
| **Member 2** | Khizra Khan (22F-3592), GitHub [@KhizraKhan725](https://github.com/KhizraKhan725) |
| **Jira project** | https://medislot-clinic-9c.atlassian.net/jira/software/projects/QP/boards/34 |
| **Repository** | https://github.com/hadiajaved/QuickPOS |

## Features

- **Navigation & Header**: sticky header, QuickPOS brand, Features / Pricing / Contact links, Sign Up CTA, accessible mobile menu.
- **Hero**: headline, subheading, *Get Started* CTA and a POS checkout mockup built in HTML/CSS (cart totals are calculated in PHP).
- **Features**: four feature cards (Inventory, Analytics, Customers, Integrations) with icons.
- **Pricing**: Basic, Pro and Enterprise plans with CTAs (no payment processing).
- **Contact**: Name, Email and Message form posted to PHP with **server-side validation**, clear error messages, preserved input, and a thank-you page on success.
- **Footer**: copyright, product/company links and social-link placeholders.
- Responsive at ~375px, ~768px and ~1280px with no horizontal scrolling.

## Technologies

- PHP 8.1+ (no framework, no database, no Composer)
- HTML5, CSS3 (custom design, no template), vanilla JavaScript (progressive enhancement only)
- GitHub Actions (CI), Jira Software (Scrum)

## Project structure

```
QuickPOS/
├── index.php                 # Landing page (assembles the sections)
├── contact.php               # POST handler: validates, then redirects
├── thank-you.php             # Success page
├── includes/
│   ├── head.php              # Shared <head>
│   ├── validation.php        # Pure validation functions (unit-tested)
│   └── sections/             # One file per Epic
│       ├── header.php  hero.php  features.php
│       └── pricing.php contact.php footer.php
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── img/favicon.svg
├── tests/
│   └── ContactValidationTest.php
└── .github/workflows/ci.yml
```

## Running locally

Requirements: PHP 8.1 or newer (`php -v`). The `mbstring` extension must be enabled (it is by default in XAMPP and most PHP installs).

**Option A: PHP built-in server (recommended)**

```bash
git clone <repository-url>
cd QuickPOS
php -S localhost:8000
```

Then open <http://localhost:8000>.

**Option B: XAMPP / WAMP**

Copy the `QuickPOS` folder into `htdocs/` (XAMPP) or `www/` (WAMP), start Apache, and open <http://localhost/QuickPOS/>.

No database, email server or login is needed. Form submissions are validated and then *simulated*: nothing is stored or sent.

## How the contact form works

1. `includes/sections/contact.php` renders a `POST` form to `contact.php`. The HTML form uses `novalidate` so that validation is done (and can be demonstrated) on the server.
2. `contact.php` calls `validate_contact($_POST)` from `includes/validation.php`.
   - **Invalid:** errors and the user's input are stored in the session and the user is redirected back to `index.php#contact`, where each field shows its message (Post/Redirect/Get).
   - **Valid:** the user is redirected to `thank-you.php`.
3. Validation rules: Name is required (max 100 chars); Email is required and checked with `filter_var(..., FILTER_VALIDATE_EMAIL)`; Message is required (10–2000 chars). All output is escaped with `htmlspecialchars`. A hidden honeypot field filters simple bots.

## Testing

Tests are plain PHP (no PHPUnit needed) and live in `tests/`.

```bash
php tests/ContactValidationTest.php
```

They cover: empty name, whitespace-only name, invalid email formats, empty email, empty message, too-short message, over-long name, **valid input accepted**, all-empty input, non-string input and HTML escaping. The script exits with code `1` if any assertion fails.

PHP syntax check for every file:

```bash
# Linux / macOS / Git Bash
find . -name "*.php" -exec php -l {} \;
```

## Continuous Integration

`.github/workflows/ci.yml` runs on:

- pushes to `main`, `feature/**` and `bugfix/**`
- pull requests targeting `main`

On an `ubuntu-latest` runner it checks out the code, sets up PHP 8.2, runs `php -l` on **every** `.php` file (any syntax error fails the job), and runs the contact-form tests (any failed assertion fails the job). Results are visible in the repository's **Actions** tab.

## Workflow

- Jira issue keys are used in branch names (`feature/QP-12-pricing-section`), commit messages (`QP-12: Add pricing cards`) and PR titles.
- Every feature or fix is merged to `main` through a Pull Request reviewed by the other group member, after CI passes.
