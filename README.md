# Shaaciye Travel Agence - Management System

A professional, enterprise-level management system tailored for Travel Agencies, built with PHP, MySQL, and the AdminLTE 3 template.

## 🚀 Key Features

### 🛂 Visa Services
- Manage visa applications with status tracking (Pending, Approved, Rejected).
- Record application dates, expiry dates, and service fees.

### 🕋 Hajj & Umrah
- Specialized module for religious travel registration.
- Track pilgrim types, years, and payment statuses (Unpaid, Partial, Fully Paid).
- Quick dashboard stats for active pilgrims.

### 🎫 Flight Tickets
- Record and manage flight tickets with PNR codes and ticket numbers.
- Route tracking (Departure/Arrival) and airline management.

### 💰 Invoices & Billing
- Generate professional invoices for customers.
- Track payment status and due dates.

### 👥 Core Management
- **Customers**: Full registration with photo upload and trip/package assignment.
- **Agents**: Manage agency staff and external agents.
- **Sponsors**: Track corporate sponsors and companies.
- **Trips & Packages**: Flexible management of destinations and travel tiers.

## 🛠 Tech Stack
- **Backend**: PHP
- **Database**: MySQL (MariaDB)
- **Frontend**: Bootstrap 4 / AdminLTE 3
- **Icons**: Font Awesome 5

## 📥 Installation

1. **Clone/Copy** the project into your local server directory (e.g., `htdocs` for XAMPP).
2. **Database Setup**:
   - Create a database named `shaaciye_travel_agence_db`.
   - Update `lib/db.php` if your MySQL port or credentials differ (Default: port `3307`).
3. **Run Migrations**:
   - Access `migrate_users.php` via your browser to initialize the necessary user table columns.

## 🔑 Default Credentials
- **Username**: `admin`
- **Password**: `admin123`

---
*Created by Shaaciye Travel Agence Team*
