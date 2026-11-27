# Chalkbyte - Learning Management System (LMS)

A modern, responsive, high-performance single-page educational website and content management panel built on **PHP Laravel 11**, **MySQL / SQLite**, **HTML5 / CSS3**, **Bootstrap 5**, and **JavaScript**.

---

## 🎨 1. Design & Brand Identity

- **Primary Blue**: `#1456A0`
- **Secondary Blue**: `#2475D5`
- **Background**: `#FFFFFF`
- **Light Section Background**: `#F4F8FD`
- **Text Color**: `#1D2939`
- **Typography**: Inter & Poppins (via Google Fonts)
- **Styling**: Clean modern educational technology layout with smooth scrolling, subtle animations, rounded buttons, and hover card lifts.

---

## 🌐 2. Public Single-Page Architecture

All sections are rendered dynamically from the database in the exact specified order:

1. **Header / Navbar**: Chalkbyte brand logo, smooth-scroll links (Home, About Us, Why Chalkbyte, Vision & Mission, Reviews, FAQ, Contact), Get Started CTA button, and responsive mobile hamburger menu.
2. **Hero / Banner**: "Learn Smarter. Build Your Future.", dynamic subtitle, primary & secondary action buttons, interactive statistics badges (15,000+ Active Learners, 4.9/5 Rating), and educational graphic.
3. **About Us**: Company introduction, educational philosophy, bulleted highlights, and 4 impact statistics (Students, Courses, Success Rate, Guided Hours).
4. **Why Chalkbyte**: 6 responsive feature cards with icons:
   - Smart Learning Experience
   - Expert Educators
   - Quality Learning Resources
   - Student-Centric Approach
   - Flexible Learning
   - Progress Tracking
5. **Our Vision and Mission**: Two distinct pillar cards outlining the long-term vision, mission statement, and key commitments.
6. **Student Reviews / Testimonials**: Responsive carousel with student avatar, name, course/company designation, star ratings (1-5), and authentic testimonials with smooth prev/next navigation controls.
7. **FAQ Section**: Accordion-based frequently asked questions with smooth expand/collapse animations.
8. **Contact Us**:
   - Interactive submission form (Name, Email, Phone, Subject, Message) with real-time AJAX feedback and server-side validation.
   - Contact details card (Email, Phone, Headquarters address).
   - Embedded Google Map view.
9. **Footer**: Chalkbyte logo, company overview, quick links, program directory, social media buttons (LinkedIn, X/Twitter, Facebook, Instagram, YouTube), privacy/terms modals, and dynamic copyright year.

---

## 🔒 3. Admin Panel (`/admin`)

Access the secure dashboard at `http://localhost:8000/admin` (or `/admin/login`).

### Default Administrator Credentials:
- **Email**: `admin@chalkbyte.com`
- **Password**: `password123`

*(Legacy backup admin: `admin@example.com` / `password`)*

### Admin Capabilities:
- **Dashboard Overview**: Total enquiries, unread enquiries badge, total student reviews, active FAQs, active website sections counter, recent enquiries table with quick status changer.
- **Website Settings**: Site name, custom logo upload, favicon upload, primary/secondary brand colors, contact email, phone, physical address, Google Maps iframe URL, social links, footer description, and SEO meta tags.
- **Hero Banner Management**: Heading, subheading, description, CTA button texts/links, trust metrics, image upload, and homepage visibility toggle.
- **About Us Management**: Story, primary & secondary descriptions, 4 custom numbers & labels, key highlights, optional image upload, and active toggle.
- **Why Chalkbyte (Features) CRUD**: Add, edit, delete, toggle active/inactive status, and display order.
- **Vision & Mission Management**: Vision & Mission headlines, descriptions, key pillar points, optional images, and active toggle.
- **Student Reviews (Testimonials) CRUD**: Add, edit, delete, star ratings (1-5), photo upload, and active toggle.
- **FAQ Manager CRUD**: Add, edit, delete, category categorization, display order, and active toggle.
- **Contact Enquiries Management**: Filter by status (*New*, *In Progress*, *Resolved*) and read state (*Unread*, *Read*), full enquiry detail viewer, email reply button, internal admin notes logger, and deletion.

---

## 🗄️ 4. Database Setup & Migrations

### A. Run with SQLite (Default - Ready out-of-the-box)
The project comes pre-configured with SQLite and fully migrated and seeded:
```bash
php artisan migrate --seed
```

### B. Run with MySQL (e.g., XAMPP MySQL)
1. Start MySQL in your XAMPP Control Panel.
2. In phpMyAdmin or MySQL CLI, create a new database:
   ```sql
   CREATE DATABASE chalkbyte CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
3. Update your `.env` file:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=chalkbyte
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Run migrations and database seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```
   *(Alternatively, import the pre-generated MySQL 8 SQL file located at `database/chalkbyte_mysql.sql` directly into phpMyAdmin or MySQL).*

---

## 🚀 5. Local Development Commands

### Start the Laravel Application Server:
```bash
php artisan serve
```
Open your browser at:
- **Public Website**: `http://127.0.0.1:8000`
- **Admin Dashboard**: `http://127.0.0.1:8000/admin`

### Run Automated Tests:
```bash
php artisan test --filter=ChalkbyteWebsiteTest
```

---

## 📁 6. Project Structure Overview

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php             # Public single-page website & AJAX contact submit
│   │   │   └── Admin/
│   │   │       ├── AdminAuthController.php    # Admin authentication & session security
│   │   │       ├── DashboardController.php    # Dashboard metrics & recent enquiries
│   │   │       ├── WebsiteSettingController.php # Brand identity, contact info & SEO
│   │   │       ├── HeroBannerController.php   # Hero banner content & images
│   │   │       ├── AboutSectionController.php # About section & statistics
│   │   │       ├── FeatureController.php      # Why Chalkbyte CRUD
│   │   │       ├── VisionMissionController.php# Vision & Mission management
│   │   │       ├── TestimonialController.php  # Student reviews CRUD
│   │   │       ├── FaqController.php          # FAQs CRUD
│   │   │       └── ContactEnquiryController.php# Contact inquiries management
│   │   └── Middleware/
│   │       └── AdminMiddleware.php            # Admin route protection
│   └── Models/
│       ├── WebsiteSetting.php
│       ├── HeroBanner.php
│       ├── AboutSection.php
│       ├── Feature.php
│       ├── VisionMission.php
│       ├── Testimonial.php
│       ├── Faq.php
│       └── ContactEnquiry.php
├── database/
│   ├── chalkbyte_mysql.sql                    # Standalone MySQL 8 dump with schema & seed data
│   ├── migrations/                            # 8 Schema migrations
│   └── seeders/
│       └── ChalkbyteSeeder.php                # Complete realistic initial content
├── resources/
│   └── views/
│       ├── home.blade.php                     # Complete responsive single-page homepage
│       └── admin/
│           ├── layouts/app.blade.php          # Premium blue/white admin master template
│           ├── dashboard.blade.php            # Statistics overview & recent activities
│           ├── auth/login.blade.php           # Secure admin sign in
│           ├── settings/edit.blade.php        # Website settings
│           ├── hero/edit.blade.php            # Hero banner settings
│           ├── about/edit.blade.php           # About Us settings
│           ├── features/                      # Index, Create, Edit
│           ├── vision-mission/edit.blade.php  # Vision & Mission
│           ├── testimonials/                  # Index, Create, Edit
│           ├── faqs/                          # Index, Create, Edit
│           └── enquiries/                     # Index, Show & status manager
└── routes/
    └── web.php                                # Clean, named public & admin routes
```
