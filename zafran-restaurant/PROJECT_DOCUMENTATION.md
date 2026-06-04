# Zafran Restaurant - Project Documentation

## 🍽️ Project Overview
**Zafran Restaurant** is a premium, high-end restaurant website designed with a modern, elegant aesthetic. It features a fully functional front-end for customers to explore the menu and make reservations, and a powerful back-end (Admin Panel) for management to oversee operations.

---

## 🚀 Key Features

### Front-End (Customer Facing)
- **Home Page**: Elegant hero section, restaurant statistics, "About Us" teaser, featured signature dishes, and customer testimonials.
- **Menu Page**: Categorized view of all dishes (Starters, Mains, Grills, Desserts, etc.).
- **Reservation System**: Interactive booking form for customers to reserve tables.
- **Contact Page**: Get-in-touch form for inquiries.
- **Visuals**: Modern typography (Cormorant Garamond & Outfit), glassmorphism effects, smooth animations (Lottie), and high-quality imagery.

### Back-End (Admin Panel)
- **Real-Time Dashboard**: Overview of today's reservations, pending approvals, total messages, and estimated revenue.
- **Reservation Management**: View, confirm, cancel, or delete guest bookings.
- **Menu Management**: Full CRUD (Create, Read, Update, Delete) for menu items, including the ability to mark items as "Featured".
- **Message Center**: Manage inquiries from the contact form.
- **Security**: Secure login system for administrators.

---

## 🛠️ Technology Stack
- **Backend**: Native PHP (8.x compatible)
- **Database**: MySQL (Relational database management)
- **Frontend**: HTML5, Vanilla CSS3 (Custom styles, no frameworks), JavaScript (ES6+)
- **Animations**: LottieFiles (for interactive preloader)
- **Design**: Google Fonts (Cormorant Garamond, Outfit)

---

## 📊 Database Schema (`zafran_db`)
The project uses a relational database with the following primary tables:

1. **`admin_users`**: Stores admin credentials (username, hashed password).
2. **`menu_items`**: Stores dish details (name, category, price, description, image path, featured status).
3. **`reservations`**: Stores booking information (guest name, email, phone, date, time, number of guests, status).
4. **`contacts`**: Stores messages received from the contact form.

---

## 📂 Project Structure
```text
/zafran-restaurant
│
├── /admin             # Administrative dashboard and login files
│   ├── index.php      # Main admin panel (Dashboard, Menu, Reservations, Messages)
│   ├── login.php      # Admin authentication
│   └── logout.php     # Session termination
│
├── /assets            # Static files
│   ├── /css           # Custom stylesheets (style.css)
│   ├── /img           # Images for dishes and branding
│   └── /animations    # Lottie JSON animation files
│
├── /config            # Configuration files
│   └── db.php         # Database connection settings
│
├── /database          # Database scripts
│   └── zafran.sql     # SQL dump for setup
│
├── /includes          # Reusable components
│   ├── header.php     # Global navigation and head metadata
│   └── footer.php     # Global footer
│
├── index.php          # Homepage
├── about.php          # About the restaurant
├── menu.php           # Restaurant menu
├── reservation.php    # Booking page
└── contact.php        # Contact page
```

---

## ⚙️ Installation & Setup
1. **Environment**: Ensure you have XAMPP/WAMP or a PHP/MySQL environment installed.
2. **Database Import**: 
   - Create a database named `zafran_db`.
   - Import `database/zafran.sql` into your MySQL server.
3. **Configuration**:
   - Update `config/db.php` with your local database credentials (host, user, password, database).
4. **Admin Access**:
   - Default URL: `localhost/zafran-restaurant/admin/`
   - Default Username: `admin`
   - Default Password: `admin123` (hashed in DB)

---

## 🎨 Design Philosophy
The project follows a **"Lahori Nights"** aesthetic:
- **Primary Colors**: Rich Dark (#111113), Accent Gold (#FFB830), and Crimson Red (#FF4D4D).
- **Typography**: Serif for headings (Classic feel) and Sans-serif for body text (Modern readability).
- **Interactions**: Subtle hover effects, glassmorphic cards, and high-quality photography to evoke a "Premium Dining" experience.
