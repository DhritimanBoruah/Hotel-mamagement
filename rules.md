# Project Rules - Laravel Hotel Management System

## 1. General Rules
- Follow Laravel conventions (MVC structure).
- Keep controllers thin, move business logic to models or service classes.
- Use meaningful variable and function names.
- Do not duplicate code (DRY principle).

## 2. Naming Conventions
- Models: Singular (Room, Booking, Customer)
- Tables: Plural (rooms, bookings, customers)
- Controllers: PascalCase with "Controller" suffix
- Variables: camelCase
- Migration files: snake_case

## 3. Folder Structure
- Controllers → app/Http/Controllers
- Models → app/Models
- Views → resources/views
- Routes → routes/web.php
- Services (if used) → app/Services

## 4. Database Rules
- Always use foreign keys
- Use proper relationships (belongsTo, hasMany)
- Use migrations only (no manual DB edits)
- Add indexes for frequently searched fields
- Never modify database directly in production

## 5. Validation Rules
- Validate all user inputs in controllers
- Use Laravel validation rules
- Never trust frontend input
- Return proper validation error messages

## 6. Security Rules
- Use authentication middleware for admin routes
- Protect forms using CSRF tokens
- Sanitize all inputs
- Restrict file uploads (images only)
- Prevent unauthorized access to routes

## 7. File Upload Rules
- Store images in storage/app/public
- Use `php artisan storage:link`
- Delete old images on update
- Limit file size (max 2MB)
- Only allow jpg, jpeg, png formats

## 8. Booking Rules
- Prevent double booking (date conflict check)
- Validate check-in date is before check-out
- Only allow booking if room is available
- Automatically calculate total price
- Handle booking status properly:
  pending, confirmed, checked_in, checked_out, cancelled

## 9. Payment Rules
- Payment must belong to a booking
- Status must be one of:
  unpaid, partial, paid, refunded
- Do not allow negative amounts
- Track payment method and reference ID

## 10. Code Quality
- Use reusable components
- Keep functions small and readable
- Comment complex logic
- Follow Laravel best practices
- Avoid hardcoded values

## 11. UI Rules
- Use consistent layout (sidebar + content)
- Show validation errors clearly
- Use pagination for large data
- Provide success/error messages
- Maintain clean and responsive UI

## 12. Git Rules
- Use meaningful commit messages
- Commit small and logical changes
- Do not commit .env file
- Use .gitignore properly

## 13. Documentation Sync Rules
- Any new feature or module MUST be reflected in architecture.md
- AI-generated code must also update architecture.md
- Developer must verify documentation after major changes
- Always include "update architecture.md" in AI prompts

## 14. AI Safety & Data Protection Rules
- AI must NOT delete or truncate database data
- Do NOT allow destructive commands like:
  - php artisan migrate:fresh
  - php artisan db:wipe
  - truncate()
- Existing data must be preserved unless explicitly approved
- Always review AI-generated migrations before running
- Never drop tables without confirmation

## 15. Production Safety Rules
- Never run destructive commands in production
- Always take database backup before schema changes
- Use soft deletes where applicable
- Log important actions (bookings, payments)

## 16. Performance Rules
- Use eager loading (with relationships)
- Optimize database queries
- Use pagination instead of loading all data
- Add indexes where needed

## 17. AI Prompt Rules (Very Important)
- Always follow rules.md when generating code
- Always update architecture.md after changes
- Never generate destructive database commands
- Ensure code is compatible with existing structure
- Prefer safe updates over risky changes