# Architecture - Laravel Hotel Management System

## 1. Project Overview
This is a Laravel-based Hotel Management System built with MVC conventions. It provides an admin panel for managing rooms, customers, bookings, and payments, with image upload support for rooms and a dashboard for operational insights.

## 2. Tech Stack
- Backend: Laravel (PHP)
- Auth: Laravel Breeze
- Database: Relational DB (via Laravel migrations)
- Frontend: Blade templates
- Storage: Laravel public disk (`storage/app/public`)
- UI: Admin layout with sidebar navigation

## 3. Module Breakdown

### Authentication
- Admin authentication using Laravel Breeze.
- Protected routes for admin functionality.

### Room Management
- Room Types and Rooms with full CRUD.
- Room images uploaded to `storage/app/public`.
- Validation on all room forms.

### Customer Management
- Customer CRUD.
- Validation on all customer forms.

### Booking System
- Booking CRUD with date validation.
- Prevents double-booking through conflict checks.
- Enforces check-in < check-out.
- Calculates total price automatically.
- Handles booking status lifecycle:
  `pending`, `confirmed`, `checked_in`, `checked_out`, `cancelled`.

### Payment System
- Payment records linked to bookings.
- Tracks amounts and status:
  `unpaid`, `partial`, `paid`, `refunded`.
- Stores payment method and reference ID.
- Rejects negative amounts.

### Dashboard
- Admin dashboard showing key stats.
- Integrated within admin layout.

## 4. Database Structure

### Tables
- `users`
- `room_types`
- `rooms` (includes `image`)
- `customers`
- `bookings`
- `payments`

### Relationships
- RoomType hasMany Rooms
- Room belongsTo RoomType
- Room hasMany Bookings
- Customer hasMany Bookings
- Booking belongsTo Room
- Booking belongsTo Customer
- Booking hasMany Payments
- Payment belongsTo Booking

## 5. Data Flow
1. Request enters route (`routes/web.php`).
2. Controller validates input.
3. Controller calls Model for business logic.
4. Model interacts with database via Eloquent.
5. Response returns to Blade view.

## 6. File Structure

### Controllers
Located in `app/Http/Controllers`:
- `AdminDashboardController.php`
- `BookingController.php`
- `ContactController.php`
- `CustomerController.php`
- `DashboardController.php`
- `PaymentController.php`
- `ProfileController.php`
- `RoomController.php`
- `ReportController.php`

### Models
Located in `app/Models`:
- `RoomType`
- `Room`
- `Customer`
- `Booking`
- `Payment`
- `User`

### Views
Located in `resources/views`:
- Admin views for rooms, customers, bookings, payments, dashboard
- Shared layouts with sidebar navigation

## 7. Routes Overview
- All admin routes are defined in `routes/web.php`.
- Admin routes use authentication middleware.
- Resource routes are used for CRUD modules.

## 8. Image Upload Flow (Rooms)
1. Admin uploads image in room create/edit form.
2. Controller validates:
   - `image` must be jpg/jpeg/png, max 2MB.
3. File stored in `storage/app/public`.
4. Image path saved in `rooms.image`.
5. On update, old image is deleted before saving the new one.
6. Displayed in room list via public storage link.

## 9. Security Measures Implemented
- Authentication middleware on admin routes.
- CSRF protection on forms.
- Input validation on all requests.
- File upload restrictions (images only, max 2MB).
- Sanitization and authorization checks.

## 10. Missing or Incomplete Parts (Suggested Improvements)
- Add service layer for booking and payment logic to keep controllers thin.
- Add soft deletes for critical entities (bookings, payments, customers).
- Add logging for admin actions (bookings, payments).
- Add database indexes for frequent searches (room number, booking dates, customer email).
- Add role-based access control if multiple admin roles are needed.
- Add API endpoints for reporting and integrations if required.
- Add automated tests for booking conflicts and payment validations.
