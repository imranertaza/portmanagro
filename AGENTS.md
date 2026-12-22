# AGENTS.md

## Project Overview

- Project: Portman Agro
- Framework: Laravel
- Frontend: Blade, CSS, JavaScript, Vue.js, Vite
- Project root: `/var/www/portmanagro`
- Frontend theme: `public_html/themes/default`
- Local development URL: `http://127.0.0.1:8000`
- Production web root: `public_html`

## General Development Rules

1. Before making changes, inspect the existing implementation and identify the actual active files.
2. Understand the existing routes, controllers, models, database relationships, Blade templates, Vue components, and CSS dependencies.
3. Prefer minimal, targeted changes.
4. Preserve existing functionality and business logic.
5. Do not redesign unrelated sections or pages.
6. Do not create duplicate functionality, settings, database columns, or components.
7. Reuse existing components, services, models, helpers, and CSS classes wherever possible.
8. Never use dummy or hardcoded data when actual database data is available.
9. Do not assume a Blade file or Vue component is active without verifying its usage.
10. Do not modify source template files unless explicitly requested.

## Design and UI Guidelines

- Maintain consistent Portman Agro branding.
- Follow the existing theme's colors, typography, buttons, icons, and spacing.
- Designs should be modern, clean, professional, and user-friendly.
- Maintain visual consistency across related pages.
- Ensure responsive layouts for desktop, tablet, and mobile.
- Avoid unnecessary animations, dependencies, and visual effects.
- Do not modify the global header or footer unless explicitly requested.

## Laravel Development

- Follow existing Laravel project conventions.
- Preserve existing routes, middleware, authentication, authorization, and validation.
- Use Eloquent relationships and existing models where appropriate.
- Use server-side validation for all submitted data.
- Use database transactions for operations that must succeed or fail together.
- Preserve backward compatibility with existing records.
- Inspect the database schema before introducing migrations.
- Never expose sensitive information or passwords.
- Use Laravel's password hashing and authentication mechanisms.

## Frontend Development

### Blade

- Preserve existing Blade layouts and reusable partials.
- Use Laravel route helpers instead of hardcoded internal URLs.
- Use dynamic database content where available.
- Avoid duplicated markup and unnecessary inline CSS.

### Vue.js

- Follow existing Vue component patterns.
- Preserve API response compatibility.
- Do not hardcode backend settings or business data.
- Handle loading, empty, and error states properly.

### CSS and Responsive Design

- Prefer existing stylesheets and reusable classes.
- Avoid unnecessary global CSS changes.
- Avoid arbitrary fixed widths that cause overflow.
- Test responsive layouts at:
  - 1440px
  - 1024px
  - 768px
  - 390px
  - 360px

## Vite and Build

- Vite public directory: `public_html`
- Vite build directory: `build`
- Production manifest: `public_html/build/manifest.json`
- Never leave `public_html/hot` enabled in production.
- When modifying Vue, JavaScript, or compiled CSS source files, run:

```bash
npm run build
```

- Verify that `public_html/build/manifest.json` exists after building.
- Production deployment requires uploading the complete updated `public_html/build/` directory.
- Blade-only changes do not normally require a Vite build.

## Portman Agro Specific Requirements

- Use the exact brand name: **Portman Agro**.
- Reuse the existing uploaded Portman Agro logo.
- Retrieve company email and other configurable business information from General Settings.
- Country dropdowns should use the existing `countries` database table.
- Bangladesh should be the default country where appropriate and available.
- Postal codes must support alphanumeric values.
- Preserve existing cart, checkout, shipping, payment, and order calculations.
- Customer pages must remain consistent with the redesigned Customer Panel.
- Customers must only access their own orders and invoices.
- Preserve existing invoice and print functionality.

## Coding and Change Restrictions

- Do not perform broad refactoring for a small feature request.
- Do not change database structure unless necessary.
- Do not install packages without a clear requirement.
- Do not remove existing features.
- Do not overwrite manual changes without inspecting them.
- Do not silently change existing business logic.
- Do not modify unrelated files.

## Verification Requirements

Before finishing:

1. Verify the actual files changed.
2. Review the complete diff.
3. Check for syntax errors.
4. Verify affected routes and functionality.
5. Test responsive behavior where relevant.
6. Check browser console errors when applicable.
7. Confirm existing functionality remains intact.
8. Identify any required migrations or Vite builds.

## Final Report

After every task, provide:

- Summary of changes.
- Exact files modified.
- Any database migration required.
- Whether a Vite build is required.
- Tests performed and their results.
- Any remaining issues or limitations.

**Important:** Never claim that a feature is complete or tested unless it has actually been implemented and verified.
