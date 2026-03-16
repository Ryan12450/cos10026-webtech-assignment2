# Brew & Go Coffee Shop Website

## Project Overview

This is a comprehensive coffee shop website for "Brew & Go Coffee" - a premium coffee business operating in Kuching, Sarawak. The website features a complete e-commerce system with membership functionality, admin dashboard, job application system, and customer enquiry management.

## ⚠️ Important Database Configuration

**This project uses MySQL port 3306.**

### Database Setup Instructions

#### Prerequisites

- XAMPP installed with MySQL configured to use port 3306
- PHP 7.4 or higher
- Web browser

#### Step 1: Configure XAMPP to use Port 3306

1. Open XAMPP Control Panel
2. Stop MySQL service if running
3. Click "Config" next to MySQL → "my.ini"
4. Change the line to show `port=3306`
5. Save the file and restart MySQL service

#### Step 1.1: Configure phpMyAdmin for Port 3306

To access the database through phpMyAdmin with the custom port:

1. Navigate to your phpMyAdmin installation folder (usually `C:\xampp\phpMyAdmin\`)
2. Open `config.inc.php` file in a text editor
3. Find the server configuration section and add the following line:
   ```php
   $cfg['Servers'][$i]['port'] = '3306';
   ```
4. Save the file and restart Apache service
5. Now you can access phpMyAdmin at `http://localhost/phpmyadmin` and it will connect to MySQL on port 3306

#### Step 2: Database Setup (Run these 3 files in order)

**IMPORTANT: Execute these files in the exact order shown below:**

1. **First, run: `db_conn.php`**

   - Creates the database connection using port 3306
   - Creates the main database: `coffee_shop_db`
   - Sets up database connection functions

2. **Second, run: `setup_database.php`**

   - Creates the main database tables:
     - `admin` table (for admin users)
     - `user` table (for registered members)
     - `enquiry` table (for customer enquiries)
     - `membership` table (for membership records)
     - `ip_block` table (for anti-spam protection)
   - Automatically creates default admin account (Username: Admin, Password: Admin)

3. **Third, run: `setup_job_applications.php`**
   - Creates the `job_applications` table for career applications
   - Handles file uploads (CV and photos) with BLOB storage
   - Includes migration support for existing installations

#### Step 3: Access the Website

- Navigate to: `http://localhost/[your-project-folder]/index.php`
- Admin login: `http://localhost/[your-project-folder]/login.php` (Username: Admin, Password: Admin)

---

## 📁 File Structure & Functionality

### 🔧 Core Configuration Files

- **`db_conn.php`** - Database connection configuration (uses port 3306)
- **`setup_database.php`** - Main database and tables setup
- **`setup_job_applications.php`** - Job applications table setup

### 🏠 Main Pages

- **`index.php`** - Homepage with company story, promotions, news, and locations
- **`aboutme1.php`** - About page for team member 1 (ZhiHong)
- **`aboutme2.php`** - About page for team member 2 (Hannah)
- **`aboutme3.php`** - About page for team member 3 (Eve)
- **`aboutme4.php`** - About page for team member 4 (Darren)
- **`acknowledgement.php`** - Image and resource acknowledgments

### 🛍️ Product & Shopping System

- **`product1.php`** - Basic Brew coffee menu (Americano, Latte, Cappuccino, etc.)
- **`product2.php`** - Artisan Brew coffee menu (Specialty coffees)
- **`product3.php`** - Non-Coffee beverages menu (Tea, Matcha, Chocolate)
- **`product4.php`** - Hot Beverages menu
- **`cart.php`** - Shopping cart display and management
- **`cart_handler.php`** - Processes cart operations (add, remove, update quantities)
- **`checkout.php`** - Checkout process and order summary
- **`payment_gateway.php`** - Payment processing simulation
- **`my_orders.php`** - User's order history and tracking

### 👥 User Management System

- **`registration.php`** - New member registration form
- **`registration_process.php`** - Processes user registration
- **`login.php`** - User login page with "Remember Me" functionality
- **`login_process.php`** - Handles user authentication
- **`logout.php`** - User logout and session cleanup
- **`forgot_password.php`** - Password recovery request form
- **`reset_password.php`** - Password reset link handling
- **`set_new_password.php`** - New password setting form
- **`user_credits.php`** - User credit balance and top-up system

### 📧 Communication System

- **`enquiry.php`** - Customer enquiry form with anti-spam protection
- **`enquiry_process.php`** - Processes and stores customer enquiries
- **`get_enquiry.php`** - Retrieves enquiry data for admin
- **`view_enquiry.php`** - Admin view for all customer enquiries

### 💼 Job Application System

- **`joinus.php`** - Career opportunities and job application form
- **`joinus_process.php`** - Processes job applications with file uploads
- **`view_job.php`** - Admin view for all job applications
- **`job_applications_dashboard.php`** - Admin dashboard for application management
- **`get_application.php`** - Retrieves application data
- **`get_file.php`** - Handles file downloads for uploaded CVs and photos
- **`view_file.php`** - Displays uploaded files

### 🛡️ Admin Management System

- **`admin_dashboard.php`** - Main admin control panel with statistics
- **`user_management.php`** - Complete CRUD operations for user accounts
- **`create_user.php`** - Admin form to create new users
- **`edit_user.php`** - Admin form to modify user details
- **`delete_user.php`** - Admin function to remove users
- **`user_process.php`** - Processes admin user management actions
- **`view_membership.php`** - View all registered members
- **`get_member.php`** - Retrieves member data for admin

### 🔍 Search & Navigation

- **`search_results.php`** - Search functionality across the website
- **`current_activities.php`** - Current events and activities
- **`past_activities.php`** - Historical events and activities
- **`coming_soon.php`** - Upcoming features placeholder

### 🎨 Enhancement Pages

- **`enhancements1.php`** - First enhancement feature
- **`enhancement2.php`** - Second enhancement feature

### 📁 Supporting Directories

#### `/includes/` - Reusable Components

- **`header.inc`** - HTML head section and meta tags
- **`nav.inc`** - Main navigation menu
- **`footer.inc`** - Website footer
- **`banner.inc`** - Reusable banner component
- **`loading_screen.inc`** - Page loading animation
- **`auth.inc.php`** - Authentication helper functions
- **`anti_spam.inc.php`** - Anti-spam and rate limiting functions
- **`database.inc`** - Database helper functions

#### `/styles/` - Styling

- **`style.css`** - Main stylesheet (11,493 lines of comprehensive CSS)
- **`/images/`** - Style-related images

#### `/images/` - Media Assets

- Product images, banners, news images, and user profile pictures
- **`/profile/`** - User uploaded profile pictures

#### `/font/` - Typography

- Custom fonts used throughout the website

---

## 🌟 Key Features

### 🔐 Security Features

- **Anti-spam Protection**: IP-based rate limiting and blocking system
- **Session Management**: Secure login/logout with "Remember Me" functionality
- **Input Validation**: Comprehensive server-side validation for all forms
- **File Upload Security**: Secure handling of CV and photo uploads with type validation

### 💳 E-commerce Functionality

- **Shopping Cart**: Add, remove, update quantities, and manage orders
- **Payment Simulation**: Complete checkout process with payment gateway simulation
- **Member Pricing**: Different prices for members vs non-members
- **Credit System**: Users can top-up and use credits for purchases

### 👤 User Experience

- **Responsive Design**: Mobile-friendly layout across all devices
- **Interactive Elements**: Smooth animations and loading screens
- **Search Functionality**: Site-wide search capability
- **Dynamic Content**: Real-time updates for cart, user balance, and notifications

### 📊 Admin Features

- **Comprehensive Dashboard**: Statistics, user management, and content control
- **CRUD Operations**: Complete Create, Read, Update, Delete for all entities
- **File Management**: Download and view uploaded files
- **Analytics**: Track applications, enquiries, and user registrations

### 🛠️ Technical Features

- **Database Design**: Normalized database structure with proper relationships
- **Error Handling**: Comprehensive error management and user feedback
- **Form Validation**: Both client-side and server-side validation
- **Session Security**: Secure session handling with proper cleanup

---

## 🚀 Getting Started

1. **Install XAMPP** and configure MySQL to use port 3306
2. **Place project files** in your XAMPP htdocs directory
3. **Run database setup files** in the specified order:
   - Access `db_conn.php` first
   - Then run `setup_database.php`
   - Finally run `setup_job_applications.php`
4. **Access the website** at `http://localhost/[project-folder]/index.php`
5. **Admin access**: Login with Username: "Admin", Password: "Admin"

---

## 👥 Team Members

- **ZhiHong**
- **Hannah**
- **Eve**
- **Darren**

---
