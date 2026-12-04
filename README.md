# Krira — Luxury Bridal Lehengas & Designer Gowns

A responsive PHP e-commerce boutique exclusively curated for **Bridal Lehengas, Festive Party Lehengas, Designer Gowns, Reception Gowns, and Indo-Western Couture**, styled in a warm luxury beige palette with *Playfair Display* and *Plus Jakarta Sans*.

Built with **PHP 8.x**, **Tailwind CSS**, **Firebase Auth**, **Google Cloud Firestore (`krira-a93e7`)**, **Cash on Delivery (COD)** checkout, and **Web3Forms** order email notifications (`singhchandini843@gmail.com`).

---

## Features & Architecture

- **Luxury Beige Identity:** Warm Alabaster (`#FAF8F5`), Soft Oat (`#F4EFE6`), Champagne Sand (`#D9C8B0`), Camel Bronze (`#8F7453`), and Espresso Cocoa (`#261C12`).
- **Curated Lehenga & Gown Catalog:** 12 bridal lehengas and couture gowns across 5 collections (`Bridal Lehengas`, `Party & Festive Lehengas`, `Designer Gowns`, `Reception Gowns`, `Indo-Western Gowns`), named and described in refined English.
- **Customer Authentication:** `login.php` & `signup.php` powered by Firebase Auth REST API (`krira-a93e7`) with local JSON fallback (`data/users.json`).
- **Cash on Delivery Checkout (`checkout.php`):** Collects Full Name, 10-digit Mobile Phone, Email, Full Delivery Address, City, State, and PIN Code with zero prepaid payment gateway required.
- **Automated Order Email Delivery (`includes/mailer.php`):** Sends structured order receipts to `singhchandini843@gmail.com` via Web3Forms (`WEB3FORMS_ACCESS_KEY`) with local log tracking in `data/mail_logs.json`.
- **Google Cloud Firestore Persistence:** Orders sync directly to the Firestore `orders` collection (`includes/firestore.php`) with automatic JSON fallback (`data/orders.json`).

---

## Project Structure

```
krira/
├── api/index.php                # Vercel serverless router bridge
├── assets/
│   ├── css/style.css            # Luxury beige design tokens & print rules
│   ├── images/                  # Local bespoke bridal lehenga photography
│   └── js/main.js               # Cart AJAX, size selector, gallery & toasts
├── actions/
│   ├── auth-actions.php         # Login, Signup & Logout endpoints
│   ├── cart-actions.php         # Bag management & coupon actions (UTSAV20, KRIRA500)
│   └── process-order.php        # Checkout processor, Firestore sync & Web3Forms mail
├── config/
│   ├── app.php                  # Error suppression, session bootstrap & constants
│   ├── firebase.php             # Firebase project configuration (krira-a93e7)
│   └── mail.php                 # Web3Forms configuration
├── includes/
│   ├── http.php                 # Unified HTTP transport helper (cURL/stream/CLI)
│   ├── auth.php                 # Firebase Auth service
│   ├── cart.php                 # Session shopping bag & coupon logic
│   ├── firestore.php            # Firestore REST client
│   ├── mailer.php               # Web3Forms + native mail() dispatcher
│   ├── products_data.php        # 12 curated Lehengas & Designer Gowns
│   ├── header.php, navbar.php, footer.php
├── cart.php, checkout.php, index.php, login.php, signup.php, logout.php, order-success.php, product.php, test-firebase.php
├── Dockerfile, render.yaml, vercel.json
```

---

## Running Locally

```powershell
php -S localhost:8000
```

- Storefront: `http://localhost:8000`
- Login: `http://localhost:8000/login.php`
- Diagnostics & Email Test: `http://localhost:8000/test-firebase.php`

---

## Environment Variables (Render / Vercel)

Set `WEB3FORMS_ACCESS_KEY` in your Render or Vercel dashboard (and `APP_URL` if using a custom domain). After deploying on Render/Vercel, open your Web3Forms dashboard and verify your deployed domain is allowed (or keep `WEB3FORMS_ORIGIN` set if restricting origins).
