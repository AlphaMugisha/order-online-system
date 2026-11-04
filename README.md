# Hotel Restaurant Online Ordering System

## Overview

A PHP-based restaurant ordering project. The repository is organized into `admin/`, `user/`, `includes/`, and `assets/`, with a restaurant database export in `hotel_resto.sql`.

## Mission

Make it easier for customers to browse a restaurant's offering and place orders through a web interface, while giving staff a place to manage the ordering workflow.

## Goals

- Organize customer-facing and administrative pages separately.
- Store restaurant and order data in a structured database.
- Make the ordering process understandable from selection through confirmation.
- Keep shared PHP logic in reusable includes.
- Improve validation, access control, and order-status handling.

## Technology

- PHP
- MySQL
- HTML, CSS, and JavaScript as used by the interface

## Project structure

- `index.php` — main entry page
- `user/` — customer-facing pages
- `admin/` — administration pages
- `includes/` — shared application code
- `assets/` — static assets
- `hotel_resto.sql` — database export

## Local setup

1. Install XAMPP and start Apache and MySQL.
2. Create a database in phpMyAdmin and import `hotel_resto.sql`.
3. Configure the database connection in the relevant include file without committing private credentials.
4. Place the project in `htdocs` and open it through localhost.

## Next steps

Document the exact customer and admin actions after reviewing the running application, and test order validation and status transitions before deployment.
