# DevBlog - Laravel Web Application
A comprehensive blog application built with Laravel 11, featuring a modern UI, robust authentication, role-based access control (Admin/User), and rich content management.

## Features
**Authentication & Security**
- User Registration & Login: Secure authentication system.
- Email Verification: Users must verify their email before logging in.
- Password Reset: Forgot/Reset password functionality via email.
- Change Password: Logged-in users can securely update their password.
-  Role-Based Access Control (RBAC): Distinction between Regular Users and Admins.

**User Features**
- Profile Management: Update name and upload avatar/profile picture.
- Create & Manage Posts: Full CRUD (Create, Read, Update, Delete) for blog posts.
- Rich Text Editor: CKEditor 5 integration for writing beautiful articles.
- Image Uploads: Upload images for posts and avatars using Spatie Media Library.
- Privacy Settings: Choose to make posts Public (visible to everyone) or Private (only visible to you).
- Dashboard: A personalized feed of your own posts.

**Public Features**
- Home Page Feed: A clean, social-media style feed showing all public posts from all users.
- Post View: Dedicated page for reading full articles.

**Admin Features**
- Admin Dashboard: Overview of total users, posts, and recent activity.
- User Management: View all users, delete users, and promote/demote users to Admin.
- Post Management: View all posts, toggle visibility (Public/Private), and delete inappropriate content.

## 🛠️ Tech StackFramework: 
- Laravel 11
- Database: MySQL
- Styling: Tailwind CSS (via CDN)
- Icons: FontAwesome 6 (via CDN)
- Rich Text Editor: CKEditor 5
- Packages:
- spatie/laravel-medialibrary (Image handling)
- spatie/laravel-sluggable (SEO-friendly URLs)

## ⚙️ Installation Guide
Follow these steps to set up the project locally.
1. Clone & Install Dependencies
```md
# Clone the repository (if applicable) or go to your project folder
cd DevBlog

# Install PHP dependencies
composer install
``

2. Environment Setup# Copy the .env file
``md
cp .env.example .env
``

## Generate App Key
``md
php artisan key:generate
``
3. Database Configuration
1. Create a MySQL database named devblog (or whatever you prefer).
2. Open .env and update your database credentials:
``md
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=devblog
DB_USERNAME=root
DB_PASSWORD=
``
4. Media Library Setup
Ensure the storage link is created so images are accessible publicly.
``md
php artisan storage:link
``

5. Run Migrations
This will create all necessary tables (Users, Posts, Media, etc.).
``md
php artisan migrate
``

6. Start the Serverphp artisan serve
Visit http://127.0.0.1:8000 in your browser.

## 👑 How to Create an Admin User
By default, all new registrations are "Regular Users". To make yourself an Admin:
**Option 1: Via Database (Easiest)**
1. Register a new account on the website.
2. Open your database (phpMyAdmin or TablePlus).
3. Go to the users table.
4. Find your user and set the is_admin column to 1.

**Option 2: Via Tinker (Command Line)**
``md
php artisan tinker

# Inside Tinker shell:
$user = App\Models\User::where('email', 'your@email.com')->first();
$user->is_admin = true;
$user->save();
exit;
``
