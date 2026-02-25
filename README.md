# Robobotica Subscription Platform

Robobotica is a premium subscription-based concierge service platform for the UAE.

## Installation Instructions

1. **Clone the repository and install dependencies:**
   ```bash
   composer install
   npm install
   ```

2. **Configure Environment:**
   Copy `.env.example` to `.env` and configure your database and Stripe keys.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database Setup:**
   Run migrations and seed the database with initial categories, plans, and an admin user.
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Build Assets:**
   ```bash
   npm run build
   ```

5. **Start the server:**
   ```bash
   php artisan serve
   ```

## Default Credentials

- **Admin User:** admin@robobotica.ae / password

## Features

- **Multi-role system:** Admin, Staff, and Client roles.
- **Subscription Management:** 3 tiers (Basic, Standard, Premium) with Stripe integration.
- **Dynamic Service Requests:** 11 service categories with customizable form templates.
- **Address Book:** Manage multiple service delivery addresses.
- **Support Chat:** In-app messaging for service requests.

## Verification Steps

1. **Registration:** Go to `/register` and complete the 3-step registration wizard.
2. **Subscription:** After login, navigate to `/subscriptions` to choose a plan.
3. **Service Request:** Go to `/requests/create` to submit a new service request using the 4-step wizard.
4. **Admin Panel:** Log in as admin and visit `/admin` to manage users, services, and view platform stats.
5. **Staff Portal:** Log in as staff to view and manage assigned requests.

## Testing

Run the test suite using:
```bash
php artisan test
```
