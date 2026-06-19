## 1. Language & Localization (Strict Boundary)
- **Codebase Language (100% English):** All variables, functions, classes, database columns, commit messages, and inline comments MUST be in English.
- **User-Facing Text (100% Indonesian):** Any text rendered in the browser for the user (UI labels, buttons, navigation) MUST be in pure Bahasa Indonesia.
- **Backend Error Messages (100% Indonesian):** Custom validation messages, exception messages, and flash toasts (`session()->flash()`) visible to the user MUST be in Bahasa Indonesia.
- **No Emojis:** Strictly NO EMOJIS in code, comments, UI text, or commit messages.
- **Comment Philosophy:** Comments must explain the "WHY" (business logic/architectural decisions), never the "WHAT" (the code already explains what it does).

## 2. Backend Strict Rules (Laravel 13)
- **Service Container & Interfaces:** Decouple complex business logic from controllers. Bind logic to Interfaces and inject them via Laravel's Service Container (Dependency Inversion). 
- **Thin Controllers:** Controllers should only handle HTTP requests, authorization (`Gate::authorize`), validation, and returning responses.
- **Form Requests Only:** Inline validation inside controllers (`$request->validate()`) is STRICTLY PROHIBITED. Always use dedicated Form Request classes.
- **Comprehensive Testing (Pest):** EVERY new feature, CRUD operation, or business logic MUST have accompanying Pest tests (HTTP Feature tests for Controllers/Endpoints, Unit tests for complex Service logic). You must prove your code works programmatically. Test coverage must include access control (Gates), validation errors, and DB state assertions.
- **Consistency:** Ensure code style is uniform. Always format code using `vendor/bin/pint --dirty --format agent` before finalizing changes.
- **Resilience:** `php artisan test` must execute without a single error or warning.

## 3. Frontend & Blade Views (Bootstrap 5.3)
- **Component-Driven UI:** Strictly utilize anonymous Blade components (e.g., `<x-button>`, `<x-alert>`) for reusable UI elements. Avoid massive, deeply nested `@include` files.
- **Zero Business Logic in Views:** Blade is for presentation ONLY. Strictly NO `@php` blocks for data manipulation or querying. All data formatting and logic must be resolved in the Controller or Model Accessors before being passed to the view.
- **Bootstrap Utility-First:** Maximize Bootstrap 5.3 utility classes (`mb-3`, `d-flex`, `text-center`, `align-items-center`) directly in HTML tags. Writing custom CSS is a last resort.
- **XSS Security Enforcement:** Always use `{{ $variable }}` for output escaping. If `{!! $variable !!}` is absolutely required, the data MUST be heavily sanitized beforehand.
- **Error State UI Integration:** Forms must utilize Laravel's `@error` directive to inherently validate UI states (e.g., applying the `is-invalid` class to inputs) and natively display the localized Indonesian error messages below the input fields.