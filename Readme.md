# Simple Social Network (PHP) - README

A small, beginner-friendly PHP social network demo designed to run locally with XAMPP. It includes user signup/login, profile pages, posts and a like action via an AJAX endpoint. The project is intentionally minimal so it's easy to read and extend.

## Project structure

Top-level files and folders you'll use:

- `app/` - PHP classes used by the app
  - `classes/Post.php` - Post-related logic
  - `classes/User.php` - User-related logic
- `config/`
  - `Database.php` - Database connection helper
- `public/` - Public web root (place this folder as your site root in XAMPP's htdocs)
  - `login.php` - Login page
  - `signup.php` - Registration page
  - `logout.php` - Logs out the user
  - `profile.php` - User profile / main page
  - `test_db.php` - Simple DB connection tester
  - `ajax/like_post.php` - AJAX endpoint to like a post
  - `assets/` - Static files (CSS and uploads)
    - `css/auth.css` and `css/style.css` - Basic styles
    - `uploads/` - Example uploaded images
  - `sql/schema.sql` - Database schema / export

## Requirements

- PHP (7.4+ recommended)
- MySQL (or MariaDB) provided by XAMPP
- XAMPP (for Windows) or similar local PHP/MariaDB stack

## Quick setup (Windows + XAMPP)

1. Install XAMPP and start Apache + MySQL.
2. Copy the project folder into XAMPP's `htdocs` (for example `C:\xampp\htdocs\social-network`).
3. Create a database in phpMyAdmin and import `public/sql/schema.sql`.
4. Open `config/Database.php` and update the DB host, name, username and password to match your environment.
5. Open your browser and visit `http://localhost/social-network/public/signup.php` to create an account, or `login.php` if you already have users.

## How it works (brief)

- `config/Database.php` provides the PDO/MySQL connection used by the app classes.
- `app/classes/User.php` handles user creation, authentication and profile retrieval.
- `app/classes/Post.php` handles creating and loading posts. The `public/ajax/like_post.php` endpoint updates likes for a post and is intended to be called from client-side JavaScript.

## Development notes

- The project is intentionally minimal and lacks production features like input sanitization, CSRF protection, password hashing configuration checks, rate limiting, and prepared statements in some places — treat this as a learning/demo project.
- Before deploying, add proper validation, use password_hash/password_verify for passwords, use prepared statements throughout, and enable HTTPS.

## Testing

- Use `public/test_db.php` to quickly verify the DB connection.
- Open developer tools in your browser to observe AJAX calls to `public/ajax/like_post.php` when liking posts.

## License

This project is provided for learning and demonstration purposes. Use and modify as you like. No warranty.
