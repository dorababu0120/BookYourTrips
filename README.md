# 🌍 Bookyour trips - Full-Stack Travel Booking Platform

**Bookyour trips** is a high-end, full-stack travel and hospitality management ecosystem. It provides a seamless experience for travelers to book Hotels, Cabs, Flights, and Tours while offering a robust management suite for service providers and administrators.

---

## 🚀 Key Features

### 👤 User Features
- **Multi-Service Booking**: One-stop-shop for Hotels, Cabs, Flights, and Tours.
- **Advanced Search & Filter**: Find the perfect stay or ride based on luxury, budget, and location.
- **Secure Authentication**: User registration and login with OTP verification for password recovery.
- **Wishlist & History**: Save favorite listings and track all past/upcoming bookings.
- **Dark Mode Support**: Dynamic UI that adapts to system preferences or manual selection.

### 🏨 Agent Features (Hotel & Cab)
- **Inventory Management**: Dedicated portals to list rooms or vehicles with pricing and availability.
- **Order Management**: Accept, reject, or complete bookings directly from the agent dashboard.
- **Direct Feedback**: View customer reviews and ratings to maintain service excellence.

### 🛠 Admin Features
- **Comprehensive Oversight**: Manage all users, agents, and listings from a central command center.
- **Financial Analytics**: Track total earnings, commissions, and revenue growth.
- **Logistics Control**: Manage refunds, driver verifications, and special promotional offers.

---

## 🔍 Deep Dive into Modules

### 🏨 Hotel Booking Engine
The Hotel module is a **multi-room inventory system** designed for granular management.
- **Room-Level Control**: Agents list specific room types (Deluxe, Suite, etc.) with unique pricing and amenities for each.
- **Dynamic Pricing**: The system automatically calculates totals based on `Room Price × Nights × Quantity`, including tax and discount logic.
- **Booking Lifecycle**: Tracks the entire guest journey from "Review Booking" to "Checked Out" status.

### 🚕 Cab & Transportation System
The Cab module is a **fleet and driver management system** focused on point-to-point logistics.
- **Vehicle Categorization**: Supports multiple classes (Sedan, SUV, Hatchback) and trip types (One-Way, Round Trip, Airport Transfer).
- **Scheduling**: Integrated with `Flatpickr` for precise pickup/drop-off timing.
- **Fleet Analytics**: Agents can access performance reports to monitor vehicle utilization and driver efficiency.

---

## 🛠 Technology Stack

- **Backend**: PHP 7.x/8.x
- **Database**: MySQL (Relational)
- **Frontend**: HTML5, CSS3, JavaScript (ES6+), Bootstrap 5
- **Icons & UI**: Font Awesome, Bootstrap Icons, Google Fonts
- **Integrations**: 
  - **PHPMailer**: Transactional emails & OTP.
  - **Flatpickr**: Advanced date-time selection.
  - **Tiny Slider & GLightbox**: Premium media display.

---

## 📂 Project Structure

```text
/Bookyour-trips
├── /Admin        # Admin Dashboard and Control Panel
├── /CabAgent     # Cab Service Provider Portal
├── /Database     # SQL Database Schema & Dumps
├── /PHPMailer    # Email Service Integration
├── /assets       # CSS, JS, Images, and Vendor Libraries
├── /API          # External API Integrations
└── *.php         # Core application pages (Hotel, Flight, Tour, Cab)
```

---

## 🔧 Installation & Setup

1. **Clone the repository**:
   ```bash
   git clone https://github.com/dorababu0120/bookyourtrips.git
   ```
2. **Setup Local Server**:
   - Move the project to your `htdocs` (XAMPP) or `www` (WAMP) folder.
   - Ensure Apache and MySQL are running.
3. **Database Import**:
   - Create a database named `bookyourtrips`.
   - Import the `.sql` file located in the `/Database` folder via PHPMyAdmin.
4. **Configuration**:
   - Update `db.php` with your local database credentials (hostname, username, password).
5. **Run the App**:
   - Open your browser and navigate to `http://localhost/bookyourtrips`.

---

## 🤝 Contributing
Contributions, issues, and feature requests are welcome! Feel free to check the [issues page](https://github.com/dorababu0120/bookyourtrips/issues).

## 📄 License
This project is licensed under the MIT License.

---
*Developed with ❤️ by [Dora Babu](https://github.com/dorababu0120)*
