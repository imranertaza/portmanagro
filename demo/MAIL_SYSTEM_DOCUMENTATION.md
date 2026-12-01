# AIRE E-Commerce — Mail & Notification System Architecture & Developer Guide

> **Target Audience:** Backend Developers / Fullstack Developers  
> **Framework:** Laravel 11.x (PHP 8.2+)  
> **Architecture:** Event-Driven, Queue-Based, Service-Oriented, Dynamic Runtime SMTP  
> **Documentation Date:** November 2026

---

## 1. Architectural Overview

The email system in this application is designed around **SOLID** and **DRY** principles:

1. **Non-blocking User Experience:** Emails are processed asynchronously via **Laravel Queues** (using the database queue driver). When a customer completes checkout, the HTTP response returns immediately without waiting for slow SMTP handshakes.
2. **Event-Driven Decoupling:** Controllers and business services do not send emails directly. Instead, domain events (e.g., `OrderPlaced`, `OrderStatusUpdated`) are dispatched.
3. **Dynamic Runtime SMTP Configuration:** Instead of relying strictly on hardcoded `.env` values, the system dynamically reads live SMTP credentials configured by administrators in the database `settings` table at the exact moment a mail is sent.

---

## 2. Order Placement Email Lifecycle (Step-by-Step)

```
[ Customer Checkout ]
         │
         ▼
[ CheckoutController@postCheckout ]
         │
         ▼
[ OrderCreationService@createFromCheckout ]
   ├── Database Transaction (Order, Items, Stock lock)
   └── OrderPlaced::dispatch($order);  ───► [ app/Events/OrderPlaced.php ]
                                                         │
                                                         ▼
                                       [ SendOrderPlacedNotification ]
                                          (implements ShouldQueue)
                                                         │ (Pushed to 'jobs' table)
                                                         ▼
                                            [ php artisan queue:work ]
                                                         │
                                                         ▼
                                            [ OrderMailService ]
                                            ├── Resolves dynamic SMTP (AppServiceProvider)
                                            ├── Customer Mail: OrderPlacedMail(order, false)
                                            └── Admin Mail:    OrderPlacedMail(order, true)
                                                         │
                                                         ▼
                                     [ resources/views/emails/order-placed.blade.php ]
```

### Detailed Breakdown:

1. **Customer Submits Checkout:**
   - **Endpoint:** `POST /checkout` (Route: `checkout.post`)
   - **Controller:** [`app/Http/Controllers/CheckoutController.php`](file:///e:/laragon/www/aire/app/Http/Controllers/CheckoutController.php) (`postCheckout`)
   - Validates the request and delegates order creation to `OrderCreationService`.

2. **Order Creation & Event Dispatch:**
   - **File:** [`app/Services/Order/OrderCreationService.php`](file:///e:/laragon/www/aire/app/Services/Order/OrderCreationService.php) (`createFromCheckout`)
   - Manages stock deduction using pessimistic locking (`lockForUpdate`), saves order items and options within a database transaction.
   - Clears cart and dispatches event:
     ```php
     OrderPlaced::dispatch($order);
     ```

3. **Event Capture & Asynchronous Queuing:**
   - **Event:** [`app/Events/OrderPlaced.php`](file:///e:/laragon/www/aire/app/Events/OrderPlaced.php)
   - **Listener:** [`app/Listeners/SendOrderPlacedNotification.php`](file:///e:/laragon/www/aire/app/Listeners/SendOrderPlacedNotification.php)
   - Because the listener implements `ShouldQueue`, Laravel serializes the order model and creates a pending record in the `jobs` table. The customer's browser immediately receives the order confirmation redirect without delay.

4. **Queue Worker Execution:**
   - When the worker runs (`php artisan queue:work`), it triggers `SendOrderPlacedNotification::handle()`, delegating to `OrderMailService::sendOrderConfirmation($order)`.

5. **Dynamic SMTP Loading at Runtime:**
   - **File:** [`app/Providers/AppServiceProvider.php`](file:///e:/laragon/www/aire/app/Providers/AppServiceProvider.php#L50-L72)
   - When Laravel's `mail.manager` resolves, it pulls live credentials from the `settings` database table:
     - `smtp_host`, `smtp_port`, `smtp_username`, `smtp_password`, `smtp_crypto`
     - `send_from` / `mail_address` -> Sender address
     - `brand_name` / `store_name` -> Sender name

6. **Dual Email Delivery:**
   - **File:** [`app/Services/Mail/OrderMailService.php`](file:///e:/laragon/www/aire/app/Services/Mail/OrderMailService.php)
   - **Customer Confirmation:** Sent to `$order->email` (fallback `$order->payment_email`) with `isAdminNotification = false`.
   - **Store Admin Notification:** Sent to `Setting::get('mail_address')` with `isAdminNotification = true`.

7. **Email Rendering (Mailable & Blade):**
   - **Mailable:** [`app/Mail/OrderPlacedMail.php`](file:///e:/laragon/www/aire/app/Mail/OrderPlacedMail.php)
   - **Template:** [`resources/views/emails/order-placed.blade.php`](file:///e:/laragon/www/aire/resources/views/emails/order-placed.blade.php)
   - Generates a responsive HTML invoice displaying order ID, dates, line items, pricing, delivery address, and store branding.

---

## 3. Other Email Workflows

### A. Order Status Updates
- **Event:** [`app/Events/OrderStatusUpdated.php`](file:///e:/laragon/www/aire/app/Events/OrderStatusUpdated.php)
- **Listener:** [`app/Listeners/SendOrderStatusUpdateNotification.php`](file:///e:/laragon/www/aire/app/Listeners/SendOrderStatusUpdateNotification.php)
- **Mailable:** [`app/Mail/OrderStatusUpdatedMail.php`](file:///e:/laragon/www/aire/app/Mail/OrderStatusUpdatedMail.php)
- **View:** [`resources/views/emails/order-status-updated.blade.php`](file:///e:/laragon/www/aire/resources/views/emails/order-status-updated.blade.php)
- **Purpose:** Automatically emails the customer when their order moves to *Processing*, *Shipped*, *Completed*, or *Cancelled*.

### B. Contact Form Inquiries
- **Mailable:** [`app/Mail/ContactInquiryMail.php`](file:///e:/laragon/www/aire/app/Mail/ContactInquiryMail.php)
- **View:** [`resources/views/emails/contact-inquiry.blade.php`](file:///e:/laragon/www/aire/resources/views/emails/contact-inquiry.blade.php)
- **Purpose:** Forwards customer inquiries from the frontend contact page directly to the store admin email.

### C. Customer Password Recovery
- **Mailable:** [`app/Mail/CustomerResetPasswordMail.php`](file:///e:/laragon/www/aire/app/Mail/CustomerResetPasswordMail.php)
- **View:** [`resources/views/emails/customer-reset-password.blade.php`](file:///e:/laragon/www/aire/resources/views/emails/customer-reset-password.blade.php)
- **Purpose:** Dispatches secure password reset links to registered customer accounts.

---

## 4. Complete File Directory & Mapping

```
app/
├── Events/
│   ├── OrderPlaced.php                              # Dispatched upon order creation
│   └── OrderStatusUpdated.php                       # Dispatched upon status transition
├── Http/Controllers/
│   └── CheckoutController.php                       # Receives checkout POST request
├── Listeners/
│   ├── SendOrderPlacedNotification.php              # Queued handler for OrderPlaced
│   └── SendOrderStatusUpdateNotification.php        # Queued handler for OrderStatusUpdated
├── Mail/
│   ├── ContactInquiryMail.php                       # Contact form submission mailable
│   ├── CustomerResetPasswordMail.php                # Password reset mailable
│   ├── OrderPlacedMail.php                          # Customer receipt & admin order alert
│   └── OrderStatusUpdatedMail.php                   # Order status change mailable
├── Providers/
│   └── AppServiceProvider.php                       # Dynamic DB-driven SMTP hook
└── Services/
    ├── Mail/
    │   └── OrderMailService.php                     # Central mail delivery orchestrator
    └── Order/
        └── OrderCreationService.php                 # Order database transaction & event firing

resources/views/emails/
├── contact-inquiry.blade.php                        # Contact inquiry email template
├── customer-reset-password.blade.php                # Password reset email template
├── order-placed.blade.php                           # Order confirmation invoice template
└── order-status-updated.blade.php                   # Order status notification template

config/
├── mail.php                                         # Laravel base mail config
└── queue.php                                        # Queue connections (database driver)
```

---

## 5. Database Settings Required for SMTP

The admin settings stored in the `settings` database table drive the dynamic mail configuration:

| Setting Key | Description | Example |
| :--- | :--- | :--- |
| `mail_protocol` | Protocol type (must be `smtp` to activate) | `smtp` |
| `smtp_host` | Hostname of the mail server | `smtp.gmail.com` / `mail.domain.com` |
| `smtp_port` | Port number | `465` (SSL) or `587` (TLS) |
| `smtp_username` | SMTP username / full email | `noreply@domain.com` |
| `smtp_password` | SMTP password or App Password | `secretpassword` |
| `smtp_crypto` | Encryption protocol | `ssl` or `tls` |
| `smtp_timeout` | Socket connection timeout in seconds | `60` |
| `send_from` | Sender email address | `orders@domain.com` |
| `mail_address` | Admin email that receives order alerts | `admin@domain.com` |
| `brand_name` | Brand / store name for headers | `AIRE` |

---

## 6. How to Run & Test During Local Development

### 1. Start the Queue Worker (Mandatory)
Because listeners implement `ShouldQueue`, emails stay queued in the database `jobs` table until processed:
```bash
php artisan queue:work
```

### 2. Inspect Queued Jobs
```sql
SELECT id, queue, attempts, reserved_at, available_at, created_at FROM jobs;
SELECT * FROM failed_jobs;
```
To retry all failed jobs:
```bash
php artisan queue:retry all
```

### 3. Diagnostic SMTP Test via Laravel Tinker
You can verify SMTP credentials without going through the checkout flow:
```bash
php artisan tinker
```
```php
app(\App\Services\Mail\OrderMailService::class)->sendTestEmail('your-email@example.com');
```

### 4. Debugging & Error Logs
Whenever an email fails to dispatch, detailed logs containing error messages, stack traces, and recipient emails are recorded in:
```
storage/logs/laravel.log
```
Search for `OrderMailService` or `SendOrderPlacedNotification` in `laravel.log`.

---

## 7. Production Deployment Checklist

1. **Supervisor Process Manager:** Keep `queue:work` permanently alive on Linux servers:
   ```ini
   [program:aire-worker]
   process_name=%(program_name)s_%(process_num)02d
   command=php /path/to/aire/artisan queue:work --sleep=3 --tries=3 --max-time=3600
   autostart=true
   autorestart=true
   user=www-data
   numprocs=2
   redirect_stderr=true
   stdout_logfile=/path/to/aire/storage/logs/worker.log
   ```
2. **Migrations:** Ensure queue and job tables are migrated:
   ```bash
   php artisan migrate
   ```
3. **Settings Cache:** After updating SMTP settings via the Admin UI, clear cached settings:
   ```bash
   php artisan cache:clear
   ```
