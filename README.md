# MedCare Clinic — Online Appointment & Schedule Portal

A dark-mode clinic and service appointment booking web application built with **Laravel 13**, **MySQL**, and **Tailwind CSS**.

## Key Features
- **Motion Hero Banner & Quick Dock:** Auto-sliding value-proposition carousel over a looping background video with floating quick-action links and direct WhatsApp inquiry.
- **Live Double-Booking Prevention:** Automatically checks booked slots for the selected date and locks unavailable times.
- **PIN-Protected Admin Dashboard:** Staff portal (`PIN: 2026`) to manage incoming bookings (`Pending`, `Confirmed`, `Completed`), send one-click WhatsApp confirmations, and add/remove treatments and RM pricing.

## Local Setup
1. Clone the repository and run `composer install`.
2. Copy `.env.example` to `.env`, configure your MySQL database (`clinic_booking`), and run `php artisan key:generate`.
3. Run `php artisan migrate --seed` and start the server with `php artisan serve`.